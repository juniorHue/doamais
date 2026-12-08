# Doa+ — Site para apresentação na faculdade

Plataforma que conecta doadores de alimentos a ONGs. Feito com HTML, CSS, JavaScript, PHP e MySQL.

## Como rodar no seu computador

1. Instale o **XAMPP** (https://www.apachefriends.org) e abra o painel.
2. Inicie os módulos **Apache** e **MySQL**.
3. Copie a pasta `doamais` inteira para `C:\xampp\htdocs\`.
4. Abra `http://localhost/phpmyadmin`, clique em **Importar** e selecione o arquivo `schema.sql`.
5. Acesse `http://localhost/doamais/` no navegador.

Se o MySQL tiver senha, ajuste o `config.php`.

## Estrutura do projeto

| Arquivo | Função |
|---|---|
| `index.php` | Página inicial |
| `sobre.php` | Problema, público-alvo, impacto social e integrantes |
| `contato.php` | Formulário de contato (salva no banco) |
| `cadastro.php` | Cadastro de usuário (senha com `password_hash`) |
| `login.php` / `logout.php` | Autenticação com sessão |
| `painel.php` | Área logada, lê dados do banco |
| `config.php` | Conexão PDO com MySQL |
| `header.php` / `footer.php` | Layout reaproveitado em todas as páginas |
| `css/style.css` | Estilos responsivos |
| `schema.sql` | Criação do banco e das tabelas |

## Antes de entregar

- Em `sobre.php`, troque os dados dos integrantes (foto, nome, RA e curso).
- Crie um repositório no GitHub e envie a pasta (a atividade prefere git).
- Grave o vídeo seguindo o `ROTEIRO-VIDEO.md` e suba no YouTube.
