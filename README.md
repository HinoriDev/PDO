🐘 CRUD com PHP PDO
Este projeto é um sistema de gerenciamento de dados (CRUD) desenvolvido em PHP, utilizando a extensão PDO (PHP Data Objects). O objetivo é demonstrar práticas seguras de conexão com bancos de dados e o uso de Programação Orientada a Objetos (POO).

🛠️ Funcionalidades e Estrutura
O projeto está organizado para separar a lógica de negócio da interface:

classepessoa.php: Contém a classe principal com os métodos de Create, Read, Update e Delete.

crud_pdo.php: Arquivo responsável pela lógica de manipulação e chamadas das funções do banco de dados.

index.php: Interface principal do sistema.

style.css: Estilização da interface para uma melhor experiência de usuário.

🛡️ Vantagens do PDO utilizadas
Segurança: Uso de Prepared Statements para evitar ataques de SQL Injection.

Portabilidade: Facilidade para trocar o driver do banco de dados (MySQL, PostgreSQL, etc.) sem alterar o código principal.

Padronização: Código limpo e modularizado seguindo princípios de POO.

🚀 Como Configurar
Certifique-se de ter um ambiente PHP (como XAMPP ou Laragon) ativo.

Clone o repositório em sua pasta htdocs ou www.

Configure as credenciais do seu banco de dados no arquivo de conexão (classepessoa.php).

Importe a estrutura da tabela necessária para o seu banco de dados SQL.
