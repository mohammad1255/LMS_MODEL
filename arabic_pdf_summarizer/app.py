import os
import re
import uuid
import traceback

import torch
import fitz  # PyMuPDF

from flask import Flask, request, jsonify
from werkzeug.utils import secure_filename
from transformers import AutoTokenizer, AutoModelForSeq2SeqLM


# =========================
# إعدادات المشروع
# =========================

MODEL_PATH = "./final_arabic_summarization_model"
UPLOAD_FOLDER = "./uploads"

ALLOWED_EXTENSIONS = {"pdf"}

MAX_INPUT_LENGTH = 512
MAX_CHUNK_TOKENS = 430

MAX_SUMMARY_LENGTH = 160
MIN_SUMMARY_LENGTH = 20

MAX_UPLOAD_MB = 100

os.makedirs(UPLOAD_FOLDER, exist_ok=True)

app = Flask(__name__)
app.config["UPLOAD_FOLDER"] = UPLOAD_FOLDER
app.config["MAX_CONTENT_LENGTH"] = MAX_UPLOAD_MB * 1024 * 1024
app.json.ensure_ascii = False


# =========================
# CORS بسيط للتجربة المحلية
# =========================

@app.after_request
def add_cors_headers(response):
    response.headers["Access-Control-Allow-Origin"] = "*"
    response.headers["Access-Control-Allow-Headers"] = "Content-Type, Authorization"
    response.headers["Access-Control-Allow-Methods"] = "GET, POST, OPTIONS"
    return response


# =========================
# فحص وجود المودل
# =========================

if not os.path.exists(MODEL_PATH):
    raise FileNotFoundError(
        f"لم يتم العثور على مجلد المودل: {MODEL_PATH}\n"
        "ضع مجلد final_arabic_summarization_model داخل نفس مجلد app.py"
    )


# =========================
# تحميل المودل
# =========================

device = "cuda" if torch.cuda.is_available() else "cpu"

print("=" * 60)
print("Loading Arabic summarization model...")
print("Device:", device)
print("=" * 60)

tokenizer = AutoTokenizer.from_pretrained(MODEL_PATH, use_fast=False)
model = AutoModelForSeq2SeqLM.from_pretrained(MODEL_PATH)

model.to(device)
model.eval()

print("Model loaded successfully.")
print("=" * 60)


# =========================
# دوال مساعدة
# =========================

def allowed_file(filename):
    return (
        "." in filename
        and filename.rsplit(".", 1)[1].lower() in ALLOWED_EXTENSIONS
    )


def clean_text(text):
    text = str(text or "")

    text = text.replace("\u200f", " ")
    text = text.replace("\u200e", " ")
    text = text.replace("\ufeff", " ")

    text = re.sub(r"[ \t]+", " ", text)
    text = re.sub(r"\n+", "\n", text)

    return text.strip()


def clean_paragraph(text):
    text = str(text or "")

    text = text.replace("\u200f", " ")
    text = text.replace("\u200e", " ")
    text = text.replace("\ufeff", " ")

    text = re.sub(r"\s+", " ", text)

    return text.strip()


def extract_paragraphs_from_pdf(pdf_path):
    """
    استخراج النص من PDF اعتماداً على الكتل النصية.
    هذه الطريقة تحافظ نسبياً على الفقرات بدل دمج الملف كله كسطر واحد.
    """

    paragraphs = []

    with fitz.open(pdf_path) as doc:
        for page_number, page in enumerate(doc, start=1):
            blocks = page.get_text("blocks")

            # ترتيب الكتل من الأعلى للأسفل ثم من اليسار لليمين
            blocks = sorted(blocks, key=lambda b: (b[1], b[0]))

            for block in blocks:
                block_text = block[4]
                block_text = clean_paragraph(block_text)

                # تجاهل النصوص الصغيرة جداً مثل أرقام الصفحات والعناوين القصيرة
                if len(block_text) >= 40:
                    paragraphs.append(block_text)

    return paragraphs


def count_tokens(text):
    input_text = "لخص النص التالي: " + str(text or "")

    token_ids = tokenizer.encode(
        input_text,
        add_special_tokens=True,
        truncation=False
    )

    return len(token_ids)


def split_long_text_by_sentences(text, max_tokens=MAX_CHUNK_TOKENS):
    """
    إذا كانت الفقرة طويلة جداً، نقسمها حسب الجمل.
    """

    text = clean_paragraph(text)

    sentences = re.split(r"(?<=[.!؟?])\s+", text)

    chunks = []
    current = ""

    for sentence in sentences:
        sentence = sentence.strip()

        if not sentence:
            continue

        candidate = current + " " + sentence if current else sentence

        if count_tokens(candidate) <= max_tokens:
            current = candidate
        else:
            if current:
                chunks.append(current.strip())

            # إذا الجملة نفسها طويلة جداً، نضيفها كما هي وسيتم قصها داخل tokenizer
            current = sentence

    if current:
        chunks.append(current.strip())

    return chunks


def build_chunks_from_paragraphs(paragraphs, max_tokens=MAX_CHUNK_TOKENS):
    """
    تجميع الفقرات ضمن أجزاء مناسبة لطول دخل المودل.
    """

    chunks = []
    current_chunk = ""

    for paragraph in paragraphs:
        paragraph = clean_paragraph(paragraph)

        if not paragraph:
            continue

        paragraph_tokens = count_tokens(paragraph)

        if paragraph_tokens > max_tokens:
            if current_chunk:
                chunks.append(current_chunk.strip())
                current_chunk = ""

            small_parts = split_long_text_by_sentences(
                paragraph,
                max_tokens=max_tokens
            )

            chunks.extend(small_parts)
            continue

        candidate = (
            current_chunk + "\n\n" + paragraph
            if current_chunk
            else paragraph
        )

        if count_tokens(candidate) <= max_tokens:
            current_chunk = candidate
        else:
            if current_chunk:
                chunks.append(current_chunk.strip())

            current_chunk = paragraph

    if current_chunk:
        chunks.append(current_chunk.strip())

    return chunks


def summarize_arabic(text):
    """
    تلخيص نص عربي باستخدام المودل المحفوظ.
    """

    text = clean_paragraph(text)

    if not text:
        return ""

    input_text = "لخص النص التالي: " + text

    inputs = tokenizer(
        input_text,
        return_tensors="pt",
        max_length=MAX_INPUT_LENGTH,
        truncation=True
    )

    inputs = {key: value.to(device) for key, value in inputs.items()}

    with torch.no_grad():
        summary_ids = model.generate(
            **inputs,
            max_length=MAX_SUMMARY_LENGTH,
            min_length=MIN_SUMMARY_LENGTH,
            num_beams=4,
            no_repeat_ngram_size=3,
            repetition_penalty=2.0,
            length_penalty=1.0,
            early_stopping=True
        )

    summary = tokenizer.decode(
        summary_ids[0],
        skip_special_tokens=True,
        clean_up_tokenization_spaces=True
    )

    return summary.strip()


def extract_pdf_text(pdf_path):
    """
    استخراج النص الكامل من PDF وإرجاع الفقرات والنص المدمج.
    """

    paragraphs = extract_paragraphs_from_pdf(pdf_path)

    if len(paragraphs) == 0:
        raise ValueError(
            "لم يتم استخراج أي نص من ملف PDF. قد يكون الملف عبارة عن صور ويحتاج OCR."
        )

    extracted_text = "\n\n".join(paragraphs)
    extracted_text = clean_text(extracted_text)

    return paragraphs, extracted_text


def summarize_pdf_by_parts(pdf_path):
    """
    استخراج النص من PDF ثم تلخيصه على أجزاء.
    """

    paragraphs, extracted_text = extract_pdf_text(pdf_path)

    chunks = build_chunks_from_paragraphs(paragraphs)

    parts = []

    for index, chunk in enumerate(chunks, start=1):
        summary = summarize_arabic(chunk)

        parts.append({
            "part_number": index,
            "original_chars": len(chunk),
            "summary": summary
        })

    return {
        "paragraphs_count": len(paragraphs),
        "chunks_count": len(chunks),
        "extracted_text": extracted_text,
        "parts": parts
    }


def build_final_summary(parts):
    """
    توليد ملخص نهائي من ملخصات الأجزاء.
    """

    all_summaries = " ".join(
        part["summary"]
        for part in parts
        if part.get("summary")
    )

    all_summaries = clean_paragraph(all_summaries)

    if not all_summaries:
        return ""

    if count_tokens(all_summaries) <= MAX_CHUNK_TOKENS:
        return summarize_arabic(all_summaries)

    sub_chunks = split_long_text_by_sentences(
        all_summaries,
        max_tokens=MAX_CHUNK_TOKENS
    )

    final_parts = []

    for chunk in sub_chunks:
        final_parts.append(summarize_arabic(chunk))

    return " ".join(final_parts).strip()


def save_uploaded_pdf(uploaded_file):
    """
    حفظ ملف PDF المرفوع مؤقتاً وإرجاع المسار والاسم الأصلي.
    """

    if uploaded_file.filename == "":
        raise ValueError("لم يتم اختيار أي ملف.")

    if not allowed_file(uploaded_file.filename):
        raise ValueError("الملف يجب أن يكون بصيغة PDF فقط.")

    original_filename = secure_filename(uploaded_file.filename)
    unique_filename = f"{uuid.uuid4().hex}_{original_filename}"

    pdf_path = os.path.join(app.config["UPLOAD_FOLDER"], unique_filename)

    uploaded_file.save(pdf_path)

    return pdf_path, original_filename


def remove_file_safely(path):
    try:
        if path and os.path.exists(path):
            os.remove(path)
    except Exception:
        pass


# =========================
# Routes
# =========================

@app.route("/", methods=["GET"])
def home():
    return jsonify({
        "success": True,
        "message": "Arabic PDF AI service is running.",
        "available_routes": [
            "GET /health",
            "POST /summarize-pdf",
            "POST /extract",
            "POST /summarize"
        ]
    })


@app.route("/health", methods=["GET"])
def health():
    return jsonify({
        "success": True,
        "message": "Flask server is running.",
        "device": device,
        "model_path": MODEL_PATH
    })


@app.route("/summarize-pdf", methods=["POST", "OPTIONS"])
def summarize_pdf_route():
    """
    هذا هو endpoint الأساسي المطلوب مع Laravel.

    Laravel يرسل PDF باسم file.
    Flask يرجع:
    - extracted_text
    - summary
    - final_summary
    - parts
    - paragraphs_count
    - chunks_count
    """

    if request.method == "OPTIONS":
        return jsonify({"success": True})

    if "file" not in request.files:
        return jsonify({
            "success": False,
            "error": "لم يتم إرسال ملف PDF."
        }), 400

    file = request.files["file"]

    pdf_path = None

    try:
        pdf_path, original_filename = save_uploaded_pdf(file)

        result = summarize_pdf_by_parts(pdf_path)
        final_summary = build_final_summary(result["parts"])

        return jsonify({
            "success": True,
            "filename": original_filename,

            "paragraphs_count": result["paragraphs_count"],
            "chunks_count": result["chunks_count"],

            "extracted_text": result["extracted_text"],

            # نرجع الاسمين حتى Laravel يقرأ أي واحد منهما
            "summary": final_summary,
            "final_summary": final_summary,

            "parts": result["parts"]
        })

    except Exception as error:
        print("ERROR in /summarize-pdf:")
        print(traceback.format_exc())

        return jsonify({
            "success": False,
            "error": str(error)
        }), 500

    finally:
        remove_file_safely(pdf_path)


@app.route("/extract", methods=["POST", "OPTIONS"])
def extract_route():
    """
    Route اختياري للتوافق مع الكود القديم.
    يستخرج النص فقط بدون تلخيص.
    """

    if request.method == "OPTIONS":
        return jsonify({"success": True})

    if "file" not in request.files:
        return jsonify({
            "success": False,
            "error": "لم يتم إرسال ملف PDF."
        }), 400

    file = request.files["file"]

    pdf_path = None

    try:
        pdf_path, original_filename = save_uploaded_pdf(file)

        paragraphs, extracted_text = extract_pdf_text(pdf_path)

        return jsonify({
            "success": True,
            "filename": original_filename,
            "paragraphs_count": len(paragraphs),

            # نرجع الاسمين للتوافق
            "text": extracted_text,
            "extracted_text": extracted_text
        })

    except Exception as error:
        print("ERROR in /extract:")
        print(traceback.format_exc())

        return jsonify({
            "success": False,
            "error": str(error)
        }), 500

    finally:
        remove_file_safely(pdf_path)


@app.route("/summarize", methods=["POST", "OPTIONS"])
def summarize_text_route():
    """
    Route اختياري لتلخيص نص مرسل مباشرة.
    يستقبل JSON:
    {
        "text": "..."
    }
    """

    if request.method == "OPTIONS":
        return jsonify({"success": True})

    try:
        data = request.get_json(silent=True) or request.form

        text = data.get("text", "") if data else ""

        text = clean_paragraph(text)

        if not text:
            return jsonify({
                "success": False,
                "error": "لم يتم إرسال نص للتلخيص."
            }), 400

        if count_tokens(text) <= MAX_CHUNK_TOKENS:
            summary = summarize_arabic(text)

            return jsonify({
                "success": True,
                "summary": summary,
                "final_summary": summary,
                "chunks_count": 1,
                "parts": [
                    {
                        "part_number": 1,
                        "original_chars": len(text),
                        "summary": summary
                    }
                ]
            })

        chunks = split_long_text_by_sentences(text, max_tokens=MAX_CHUNK_TOKENS)

        parts = []

        for index, chunk in enumerate(chunks, start=1):
            chunk_summary = summarize_arabic(chunk)

            parts.append({
                "part_number": index,
                "original_chars": len(chunk),
                "summary": chunk_summary
            })

        final_summary = build_final_summary(parts)

        return jsonify({
            "success": True,
            "summary": final_summary,
            "final_summary": final_summary,
            "chunks_count": len(chunks),
            "parts": parts
        })

    except Exception as error:
        print("ERROR in /summarize:")
        print(traceback.format_exc())

        return jsonify({
            "success": False,
            "error": str(error)
        }), 500


# =========================
# تشغيل السيرفر
# =========================

if __name__ == "__main__":
    app.run(
        host="127.0.0.1",
        port=5000,
        debug=True
    )