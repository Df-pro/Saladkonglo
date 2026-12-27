#!/usr/bin/env bash
set -eu
cd "$(dirname "$0")"
umask 077
mode="${1:-pasang}"
case "$mode" in pasang|reset) ;; *) echo 'Pilihan: pasang atau reset.'; exit 1;; esac
database='' user='' dbpass='' email='' host='' port=''
if [ "$mode" = pasang ]; then
  read -r -p 'Nama database [saladkon_website]: ' database
  read -r -p 'User database [saladkon_admin]: ' user
  read -r -s -p 'Password database: ' dbpass; echo
  read -r -p 'Host MySQL [localhost]: ' host
  read -r -p 'Port MySQL [3306]: ' port
  read -r -p 'Email login admin: ' email
fi
read -r -s -p 'Sandi admin baru (minimal 10 karakter): ' pass; echo
read -r -s -p 'Ulangi sandi admin: ' confirm; echo
if [ "$pass" != "$confirm" ]; then echo 'Sandi tidak sama.'; exit 1; fi
printf '%s\n' "$database" "$user" "$dbpass" "$host" "$port" "$email" "$pass" | php setup.php "$mode"
