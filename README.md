Markdown
# 🏥 Sistema Nascer 

Sistema interno desenvolvido para a gestão de interessadas, prontuário de atendimentos e formalização de contratos do **Plano Maternidade Nascer**.

## ✨ Funcionalidades Principais
- **CRM de Leads:** Gestão completa de pacientes interessadas (status: Aberto, Aguardando, Fechado, Perdido).
- **Prontuário Digital:** Histórico cronológico de interações com a paciente, garantindo rastreabilidade por atendente.
- **Gestão de Contratos:** Redação dinâmica via CKEditor, permitindo a personalização de cláusulas antes da impressão.
- **Painel de Controle:** Listagem proativa de contratos em aberto para facilitar o follow-up da recepção.
- **Segurança:** Sistema de login com níveis de acesso e proteção de dados sensíveis.

## 🛠️ Tecnologias Utilizadas
- **Linguagem:** PHP 8.x
- **Banco de Dados:** MySQL (PDO para persistência segura)
- **Frontend:** Bootstrap 5 & Bootstrap Icons
- **Editor de Texto:** CKEditor 5 (Custom build)

## ⚙️ Instalação e Configuração

1. **Clonar o Repositório:**
   ```bash
   git clone [https://github.com/oeduh021t/sistemanascer.git](https://github.com/oeduh021t/sistemanascer.git)
Banco de Dados:

Importe o arquivo database.sql (disponível na raiz) no seu servidor MySQL para criar a estrutura de tabelas necessária.

Conexão com o Banco:

Crie um arquivo conexao.php na raiz do projeto seguindo este modelo:

PHP
<?php
$host = 'localhost';
$db   = 'sistema_maternidade';
$user = 'seu_usuario';
$pass = 'sua_senha';
$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
Permissões:

Certifique-se de que a pasta uploads/ tenha permissão de escrita para o servidor web.

🔒 Segurança (LGPD)
Este repositório utiliza .gitignore para não versionar dados sensíveis de conexão (conexao.php) nem documentos pessoais de pacientes na pasta uploads/.

Desenvolvido para uso interno na Maternidade Domingos Lourenço - Nilópolis, RJ.


---

### 3. Subindo a Documentação Final

Agora é só dar o push para a **`main`**:

```bash
git add README.md
git commit -m "Docs: Atualizado README com instruções de instalação e funcionalidades"
git push origin main
