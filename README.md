# 🍦 Stay Frozen

## Integrantes

- Kenui Dutra Braga
- Vyctor Gabriell de Souza Martins

## Sobre o projeto

O **Stay Frozen** é um site desenvolvido para uma sorveteria. Nele, os visitantes podem conhecer os sabores, consultar preços e realizar pedidos.

O projeto foi desenvolvido utilizando PHP e possui integração com banco de dados MySQL, permitindo o gerenciamento dinâmico dos produtos.

## Funcionalidades

- Exibição dinâmica dos produtos.
- Consulta de preços e disponibilidade.
- Cadastro de novos produtos.
- Visualização dos produtos cadastrados.
- Edição das informações dos produtos.
- Exclusão de produtos.
- Pesquisa de produtos por nome ou categoria.
- Formulário para realização de pedidos.

## Tecnologias utilizadas

- HTML
- CSS
- PHP
- Bootstrap 5
- MySQL
- PDO
- XAMPP

## Banco de dados

O projeto utiliza o MySQL para armazenar as informações dos produtos.

A tabela `produtos` possui os seguintes campos:

| Campo | Descrição |
|---|---|
| id | Identificador do produto |
| nome | Nome do produto |
| descricao | Descrição do produto |
| preco | Preço do produto |
| disponivel | Disponibilidade em estoque |
| categoria | Categoria do produto |

A conexão entre o PHP e o banco de dados é realizada utilizando PDO.

## Como executar o projeto

1. Instale o XAMPP.
2. Abra o XAMPP Control Panel.
3. Inicie o Apache e o MySQL.
4. Coloque a pasta `Sorveteria` dentro da pasta `htdocs`.
5. Crie o banco de dados `stay-frozen` no phpMyAdmin e configure a tabela `produtos`.
6. Confira as configurações de conexão no arquivo `conexao.php`.
7. Acesse o projeto pelo navegador:

   http://localhost/Sorveteria/index.php

## Uso de Inteligência Artificial

Utilizamos inteligência artificial como ferramenta de apoio para aprender sobre programação, compreender códigos, identificar erros e melhorar o desenvolvimento do projeto.

A ferramenta foi utilizada como suporte durante o processo de aprendizagem e desenvolvimento.