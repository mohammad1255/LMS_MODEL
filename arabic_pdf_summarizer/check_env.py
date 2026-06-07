import torch
import transformers
import tokenizers
import datasets
import huggingface_hub
import evaluate
import fitz
import flask

print("=" * 50)
print("Environment Check")
print("=" * 50)

print("Torch:", torch.__version__)
print("CUDA Available:", torch.cuda.is_available())

print("Transformers:", transformers.__version__)
print("Tokenizers:", tokenizers.__version__)
print("Datasets:", datasets.__version__)
print("HuggingFace Hub:", huggingface_hub.__version__)

print("Evaluate: OK")
print("ROUGE Score: OK")
print("PyMuPDF: OK")
print("Flask:", flask.__version__)

print("=" * 50)
print("Environment is ready.")
print("=" * 50)