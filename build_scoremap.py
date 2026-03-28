import csv
import os
import re
import math
import json
from collections import Counter, defaultdict

TEXT_DIR = "sampled_train/sampled_train"
CSV_FILE = "sampled_train/annotations_metadata.csv"


def tokenize(text):
    text = text.lower()
    text = re.sub(r"[^a-zàâçéèêëîïôùûüÿñæœ0-9\s]", " ", text)
    return [w for w in text.split() if w]

texts = []
labels = []

with open(CSV_FILE, newline="", encoding="utf-8") as f:
    reader = csv.DictReader(f)
    for row in reader:
        file_id = row["file_id"]
        label = row["label"]

        txt_path = os.path.join(TEXT_DIR, f"{file_id}.txt")
        if not os.path.exists(txt_path):
            continue

        with open(txt_path, encoding="utf-8", errors="ignore") as txt:
            content = txt.read().strip()

        texts.append(tokenize(content))
        labels.append(label)

N = len(texts)
df = defaultdict(int)

for doc in texts:
    for word in set(doc):
        df[word] += 1

idf = {w: math.log((N + 1) / (df[w] + 1)) + 1 for w in df}

scoremap = defaultdict(float)

for doc, label in zip(texts, labels):
    tf = Counter(doc)
    total = sum(tf.values()) or 1

    for word, count in tf.items():
        tfidf = (count / total) * idf[word]
        if label == "hate":
            scoremap[word] -= tfidf
        else:
            scoremap[word] += tfidf

with open("scoremap.json", "w", encoding="utf-8") as f:
    json.dump(scoremap, f, ensure_ascii=False, indent=2)

print("scoremap.json généré avec", len(scoremap), "mots")
