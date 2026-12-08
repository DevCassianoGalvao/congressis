# Deploy (cPanel > Git Version Control)

Fluxo normal, a cada atualização:
1. Mudanças vão para o GitHub (branch `master`).
2. cPanel > Git Version Control > Manage do repositório > aba "Pull or Deploy".
3. "Update from Remote" e depois "Deploy HEAD Commit".

O deploy só copia/atualiza arquivos. Nunca apaga nada e nunca toca em:
`2026/config/config.php`, `2026/uploads/*` (imagens), `2026/logs/*.log` e `.htaccess` da raiz.
O banco de dados não é mexido.

Mudou o `.htaccess` da raiz no repo? Copie à mão para a raiz do domínio
(ele não vai no deploy porque o cPanel grava a versão do PHP nele).

`install.php` e `seed.php` não vão para o servidor.
Se o caminho da raiz mudar, ajuste `.cpanel.yml`.
