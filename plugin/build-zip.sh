#!/bin/sh
# Construit odlp-rdv.zip (à téléverser dans Extensions > Ajouter).
cd "$(dirname "$0")" && rm -f odlp-rdv.zip && zip -qr odlp-rdv.zip odlp-rdv && echo odlp-rdv.zip
