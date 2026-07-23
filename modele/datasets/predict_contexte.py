import os
import sys
import re
import joblib # pyright: ignore[reportMissingImports]


# Dossier courant
BASE_DIR = os.path.dirname(os.path.abspath(__file__))

# Charger le modèle
model = joblib.load(os.path.join(BASE_DIR, "model_academique.pkl"))
vectorizer = joblib.load(os.path.join(BASE_DIR, "vectorizer.pkl"))



def nettoyer_texte(texte):
    texte = texte.lower()
    texte = re.sub(r"http\S+", "", texte)
    texte = re.sub(r"[^a-zàâçéèêëîïôùûüÿ\s]", "", texte)
    texte = re.sub(r"\s+", " ", texte)
    return texte.strip()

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
    prediction = model.predict(vecteur)[0]
    print(prediction)