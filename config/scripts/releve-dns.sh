#!/usr/bin/env bash
# Relevé de la zone DNS de optiquedelaplace.com (ou d'un autre domaine).
#
# Usage :
#   bash releve-dns.sh                      # domaine par défaut, résolveur 1.1.1.1
#   bash releve-dns.sh optiquedelaplace.com 9.9.9.9
#
# Produit deux fichiers dans le dossier courant :
#   releve-<domaine>-<date>.txt   lisible, à joindre au dossier de bascule
#   releve-<domaine>-<date>.csv   nom;type;ttl;valeur, pour comparer avant/après
#
# Prérequis : la commande dig (paquet dnsutils / bind9-dnsutils sous Linux,
# déjà présente sur macOS). Sur Windows, lancer le script dans WSL.
#
# Le script interroge aussi directement les serveurs faisant autorité (NS)
# pour obtenir les vrais TTL et éviter un cache périmé.

set -u

DOMAINE="${1:-optiquedelaplace.com}"
RESOLVEUR="${2:-1.1.1.1}"
HORODATAGE="$(date +%Y-%m-%d_%H%M)"
TXT="releve-${DOMAINE}-${HORODATAGE}.txt"
CSV="releve-${DOMAINE}-${HORODATAGE}.csv"

if ! command -v dig >/dev/null 2>&1; then
  echo "dig est introuvable : installez dnsutils (Linux) ou utilisez macOS / WSL." >&2
  exit 1
fi

# Sous-domaines courants à tester (on ne peut pas lister une zone de l'extérieur :
# on essaie les noms habituels). Ajouter ici tout nom vu dans cPanel ou chez l'agence.
SOUS_DOMAINES=(
  "" www mail webmail smtp imap pop pop3 ftp cpanel webdisk autodiscover autoconfig
  rdv rendez-vous booking reservation shop boutique blog m api dev staging test
  _dmarc
  default._domainkey mail._domainkey dkim._domainkey selector1._domainkey
  selector2._domainkey google._domainkey k1._domainkey s1._domainkey s2._domainkey
  x._domainkey
  _autodiscover._tcp _imaps._tcp _submission._tcp _caldav._tcp _carddav._tcp
)

TYPES=(A AAAA CNAME MX TXT NS CAA SRV)

echo "nom;type;ttl;valeur" > "$CSV"

{
  echo "# Relevé DNS de ${DOMAINE}"
  echo "# Date (UTC) : $(date -u '+%Y-%m-%d %H:%M:%S')"
  echo "# Résolveur : ${RESOLVEUR}"
  echo

  echo "## Serveurs DNS faisant autorité (NS)"
  NS_LISTE="$(dig +short @"$RESOLVEUR" "$DOMAINE" NS | sed 's/\.$//')"
  if [ -z "$NS_LISTE" ]; then
    echo "AUCUN NS trouvé : domaine inexistant, résolveur injoignable ou réseau filtré."
  else
    echo "$NS_LISTE"
  fi
  echo

  echo "## SOA (serial, refresh, retry, expire, TTL négatif)"
  dig +noall +answer @"$RESOLVEUR" "$DOMAINE" SOA
  echo

  echo "## Registrar et dates (whois, si disponible)"
  if command -v whois >/dev/null 2>&1; then
    whois "$DOMAINE" 2>/dev/null | grep -iE 'registrar:|registrar url|creation date|expir|updated date|status|name server|dnssec' | sort -u
  else
    echo "whois non installé : vérifier le registrar sur https://lookup.icann.org"
  fi
  echo

  # Serveur interrogé : le premier NS faisant autorité s'il répond, sinon le résolveur.
  CIBLE="$RESOLVEUR"
  PREMIER_NS="$(echo "$NS_LISTE" | head -n1)"
  if [ -n "$PREMIER_NS" ] && dig +time=3 +tries=1 +short @"$PREMIER_NS" "$DOMAINE" SOA >/dev/null 2>&1; then
    CIBLE="$PREMIER_NS"
  fi
  echo "## Enregistrements (interrogés sur ${CIBLE})"
  echo

  for SD in "${SOUS_DOMAINES[@]}"; do
    if [ -z "$SD" ]; then NOM="$DOMAINE"; else NOM="${SD}.${DOMAINE}"; fi
    for T in "${TYPES[@]}"; do
      # NS et CAA n'ont de sens qu'à la racine ; SRV seulement pour les _service._tcp.
      case "$T" in
        NS|CAA) [ -n "$SD" ] && continue ;;
        SRV) [[ "$SD" == _*._tcp ]] || continue ;;
      esac
      REPONSE="$(dig +noall +answer +time=3 +tries=1 @"$CIBLE" "$NOM" "$T" 2>/dev/null)"
      [ -z "$REPONSE" ] && continue
      echo "$REPONSE"
      # Une ligne CSV par enregistrement : nom;type;ttl;valeur
      echo "$REPONSE" | awk -v OFS=';' '{ v=""; for (i=5;i<=NF;i++) v = v (i>5?" ":"") $i; print $1,$4,$2,v }' >> "$CSV"
    done
  done
  echo

  echo "## Synthèse e-mail"
  echo "### MX"
  dig +short @"$CIBLE" "$DOMAINE" MX
  echo "### SPF (TXT commençant par v=spf1)"
  dig +short @"$CIBLE" "$DOMAINE" TXT | grep -i 'v=spf1' || echo "aucun SPF"
  echo "### DMARC (_dmarc.${DOMAINE})"
  dig +short @"$CIBLE" "_dmarc.${DOMAINE}" TXT || true
  echo "### DKIM (sélecteurs courants)"
  for S in default mail dkim selector1 selector2 google k1 s1 s2 x; do
    R="$(dig +short @"$CIBLE" "${S}._domainkey.${DOMAINE}" TXT)"
    [ -n "$R" ] && echo "${S}._domainkey : ${R}"
  done
  echo "(Un sélecteur DKIM non standard n'apparaît pas ici : le lire dans l'en-tête"
  echo " DKIM-Signature d'un mail envoyé depuis l'ancienne boîte, champ s=.)"
  echo
  echo "## DNSSEC"
  dig +short @"$RESOLVEUR" "$DOMAINE" DS || true
  echo "(Une ligne DS ci-dessus = DNSSEC actif : à désactiver avant le changement de NS.)"
} | tee "$TXT"

echo
echo "Relevé écrit dans : $TXT et $CSV"
