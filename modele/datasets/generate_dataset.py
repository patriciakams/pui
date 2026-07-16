import pandas as pd
import random

academic_texts = [
    "Cette étude scientifique analyse les résultats de recherches récentes dans le domaine de l'intelligence artificielle.",
    "Cet article académique présente une méthodologie rigoureuse basée sur des données expérimentales vérifiées.",
    "Une publication universitaire décrit une recherche menée par des experts avec une analyse statistique détaillée.",
    "Cette recherche scientifique propose une nouvelle approche validée par des expériences et des observations.",
    "Les chercheurs présentent leurs travaux dans une revue académique avec des références bibliographiques."
]

non_academic_texts = [
    "Une publication sur internet affirme une information sans aucune preuve scientifique.",
    "Une rumeur diffusée sur les réseaux sociaux partage des informations non vérifiées.",
    "Un message viral présente une opinion personnelle sans source fiable.",
    "Une publication en ligne diffuse une information difficile à confirmer.",
    "Une annonce sur les réseaux sociaux prétend révéler une vérité sans référence officielle."
]

domaines = [
    "la santé",
    "l'éducation",
    "l'environnement",
    "la technologie",
    "l'intelligence artificielle",
    "l'économie",
    "la cybersécurité",
    "la biologie"
]


dataset = []

# 2500 données académiques
for i in range(1, 2501):
    texte = random.choice(academic_texts) + " Domaine étudié : " + random.choice(domaines)
    dataset.append([
        i,
        texte,
        "ACADEMIQUE"
    ])


# 2500 données hors académiques
for i in range(2501, 5001):
    texte = random.choice(non_academic_texts) + " Sujet concerné : " + random.choice(domaines)
    dataset.append([
        i,
        texte,
        "HORS_ACADEMIQUE"
    ])


df = pd.DataFrame(
    dataset,
    columns=[
        "id",
        "text",
        "label"
    ]
)


df.to_csv(
    "dataset_academique_hors_academique_5000.csv",
    index=False,
    encoding="utf-8"
)


print("Dataset créé avec succès !")
print(df.head())
print(df["label"].value_counts())