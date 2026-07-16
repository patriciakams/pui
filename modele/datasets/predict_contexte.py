import os
import sys
import re
import joblib # pyright: ignore[reportMissingImports]
import nltk # pyright: ignore[reportMissingImports]
from nltk.corpus import stopwords # pyright: ignore[reportMissingImports]

# Télécharger les stopwords si nécessaire
nltk.download("stopwords", quiet=True)

# Dossier courant
BASE_DIR = os.path.dirname(os.path.abspath(__file__))

# Charger le modèle
model = joblib.load(os.path.join(BASE_DIR, "model_academique.pkl"))
vectorizer = joblib.load(os.path.join(BASE_DIR, "vectorizer.pkl"))

# Stopwords français
stop_words = set(stopwords.words("french"))

# Fonction de nettoyage
def nettoyer_texte(texte):
    texte = texte.lower()

    texte = re.sub(r"http\S+|www\S+", "", texte)
    texte = re.sub(r"@\w+", "", texte)
    texte = re.sub(r"#", "", texte)

    texte = re.sub(r"[^a-zàâäéèêëîïôöùûüÿç\s]", " ", texte)

    mots = texte.split()

    mots = [
        mot for mot in mots
        if mot not in stop_words and len(mot) > 2
    ]

    return " ".join(mots)

# Vérification des arguments
if len(sys.argv) < 2:
    print("Aucun texte fourni.")
    sys.exit(1)

texte = sys.argv[1]

texte = nettoyer_texte(texte)

vecteur = vectorizer.transform([texte])

# Probabilités de chaque classe
proba = model.predict_proba(vecteur)

# Niveau de confiance
confiance = max(proba[0])

# Si la confiance est faible
if confiance < 0.75:
    print("NON_RECONNU")
else:
    prediction = model.predict(vecteur)

    if prediction[0] == 1:
        print("ACADEMIQUE")
    else:
        print("HORS_ACADEMIQUE")