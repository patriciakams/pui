import sys
import re
import os
import pandas as pd # pyright: ignore[reportMissingModuleSource]
from sklearn.feature_extraction.text import TfidfVectorizer # pyright: ignore[reportMissingModuleSource]
from sklearn.metrics.pairwise import cosine_similarity # pyright: ignore[reportMissingModuleSource]


def nettoyer(txt):
    txt = str(txt).lower()
    txt = re.sub(r"http\S+", "", txt)
    txt = re.sub(r"[^a-zàâäéèêëîïôöùûüÿç0-9/:h\s]", " ", txt)
    txt = re.sub(r"\s+", " ", txt)
    return txt.strip()


mois = {
    "janvier":"01",
    "février":"02",
    "fevrier":"02",
    "mars":"03",
    "avril":"04",
    "mai":"05",
    "juin":"06",
    "juillet":"07",
    "août":"08",
    "aout":"08",
    "septembre":"09",
    "octobre":"10",
    "novembre":"11",
    "décembre":"12",
    "decembre":"12"
}

def normaliser_date(txt):

    txt = nettoyer(txt)

    m = re.search(r"(\d{1,2})/(\d{1,2})/(\d{4})", txt)

    if m:
        return f"{int(m.group(1)):02d}/{int(m.group(2)):02d}/{m.group(3)}"

    # 10 octobre 2026

    m = re.search(
        r"(\d{1,2})\s+([a-zéûôîà]+)\s+(\d{4})",
        txt
    )

    if m:

        jour = f"{int(m.group(1)):02d}"

        mois_txt = m.group(2)

        annee = m.group(3)

        if mois_txt in mois:

            return f"{jour}/{mois[mois_txt]}/{annee}"

    return ""


def extraire_heure(txt):

    txt = nettoyer(txt)

    m = re.search(r"(\d{1,2})[:h](\d{2})", txt)

    if m:

        return f"{int(m.group(1)):02d}:{m.group(2)}"

    return ""


def extraire_montant(txt):

    txt = nettoyer(txt)

    m = re.search(r"\d+", txt)

    if m:
        return m.group(0)

    return ""


if len(sys.argv) < 2:

    print("NON_CONFIRMEE|0")

    sys.exit()

publication = sys.argv[1]

publication_nettoyee = nettoyer(publication)

BASE_DIR = os.path.dirname(os.path.abspath(__file__))

csv_path = os.path.join(BASE_DIR, "official_data", "official_information.csv")

df = pd.read_csv(csv_path)

df.fillna("", inplace=True)

df["texte"] = (
    df["categorie"] + " " +
    df["titre"] + " " +
    df["contenu"]
)

df["texte"] = df["texte"].apply(nettoyer)

documents = df["texte"].tolist()

documents.append(publication_nettoyee)

vectorizer = TfidfVectorizer()

vecteurs = vectorizer.fit_transform(documents)

publication_vecteur = vecteurs[-1]

base_vecteurs = vecteurs[:-1]

scores = cosine_similarity(
    publication_vecteur,
    base_vecteurs
)[0]

indice = scores.argmax()

score = float(scores[indice])

info = df.iloc[indice]

if score < 0.30:

    print(f"NON_CONFIRMEE|{score:.2f}")

    sys.exit()

date_pub = normaliser_date(publication)

date_csv = normaliser_date(info["date"])

if date_pub != "" and date_csv != "":

    if date_pub != date_csv:

        print("FAUSSE_INFO")

        sys.exit()

heure_pub = extraire_heure(publication)

heure_csv = extraire_heure(info["heure"])

if heure_pub != "" and heure_csv != "":

    if heure_pub != heure_csv:

        print(f"FAUSSE_INFO|{score:.2f}|HEURE")

        sys.exit()

lieu = nettoyer(info["lieu"])

if lieu != "":

    if lieu not in publication_nettoyee:

        print(f"FAUSSE_INFO|{score:.2f}|LIEU")

        sys.exit()


montant_pub = extraire_montant(publication)

montant_csv = extraire_montant(info["montant"])

if montant_pub != "" and montant_csv != "":

    if montant_pub != montant_csv:

        print("FAUSSE_INFO")

        sys.exit()

if score >= 0.75:

    print("CONFIRMEE")

else:

    print("NON_CONFIRMEE")