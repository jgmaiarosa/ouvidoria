# Ouvidoria Online

Site para registrar manifestações (reclamações, denúncias, elogios, sugestões e solicitações), com número de protocolo e painel do administrador.

Projeto em grupo do curso de Análise e Desenvolvimento de Sistemas (UNIPÊ), de 2025, feito com ajuda de IA. Em dezembro de 2026 a segurança foi revisada, também com ajuda de IA.

**Tecnologias:** PHP, MySQL, HTML, CSS e JavaScript.

## Como rodar (XAMPP)

1. Coloque a pasta em `htdocs` e ligue o Apache e o MySQL.
2. Copie `config.exemplo.php` para `config.php`. Para ter um administrador, preencha `admin_email` e `admin_senha` (8 caracteres ou mais).
3. Abra `http://localhost/ouvidoria/`. O banco e as tabelas são criados sozinhos.

## O que mudou na revisão de segurança

- Consultas preparadas no lugar de texto do usuário colado no SQL (injeção de SQL).
- Proteção contra envio de formulário por outro site (CSRF).
- Senha do administrador saiu do código.

## O que ainda falta

- A lista pública mostra o nome do autor e também as denúncias, como na versão entregue.
- O usuário não tem uma tela para acompanhar o protocolo nem ver a resposta.
- Não há limite de tentativas de login nem recuperação de senha.

É um projeto de estudo: não use com dados reais.
