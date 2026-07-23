import pandas as pd
import re
from sklearn.model_selection import train_test_split
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.linear_model import LogisticRegression
from sklearn.metrics import accuracy_score, classification_report
import pickle
import csv



df = pd.read_csv(
    "dataset_academique_hors_academique_5000.csv",
    quoting=csv.QUOTE_NONE,
    encoding="utf-8",
    on_bad_lines="skip"
)


def nettoyer_texte(text):
    text = text.lower()
    text = re.sub(r"http\S+", "", text)
    text = re.sub(r"[^a-zàâçéèêëîïôùûüÿ\s]", "", text)
    text = re.sub(r"\s+", " ", text)
    return text.strip()


df["text_clean"] = df["text"].apply(nettoyer_texte)


print(df.head())


df.to_csv(
    "dataset_clean.csv",
    index=False,
    encoding="utf-8"
)
df["label_num"] = df["label"].map({
    "ACADEMIQUE":1,
    "HORS_ACADEMIQUE":0
})

print(df.head())




X = df["text_clean"]
y = df["label"]

X_train, X_test, y_train, y_test = train_test_split(
    X,
    y,
    test_size=0.2,
    random_state=42,
    stratify=y
)

vectorizer = TfidfVectorizer(
    max_features=10000,
    ngram_range=(1,2),
    min_df=2
)

X_train_vect = vectorizer.fit_transform(X_train)
X_test_vect = vectorizer.transform(X_test)

model = LogisticRegression()
model.fit(X_train_vect, y_train)

print("Modèle entraîné")

prediction = model.predict(
    X_test_vect
)
accuracy = accuracy_score(
    y_test,
    prediction
)
print("Accuracy :", accuracy)

print(
    classification_report(
        y_test,
        prediction
    )
)


with open("model_academique.pkl","wb") as f:
    pickle.dump(model,f)


with open("vectorizer.pkl","wb") as f:
    pickle.dump(vectorizer,f)

print("Modèle sauvegardé")
