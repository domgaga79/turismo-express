# Turismo Express

[![PHP 8.4 — sintaxe](https://github.com/domgaga79/turismo-express/actions/workflows/php-lint.yml/badge.svg)](https://github.com/domgaga79/turismo-express/actions/workflows/php-lint.yml)

**Site do projeto:** [turismo.bacuridigital.com](https://turismo.bacuridigital.com) · [Catálogo Bacuri Digital](https://github.com/domgaga79/bacuri-sistemas)

> **Escopo deste repositório:** importação inicial parcial do código-fonte. A estrutura SQL foi extraída sem dados de produção; credenciais, dados pessoais e dependências adicionais não acompanham a publicação. A instalação completa ainda precisa ser validada.

Sistema PHP + MySQL para agência de turismo, excursões e pacotes turísticos, no padrão operacional dos sistemas Bacuri Digital.

## Módulos incluídos

- Login com perfis: Administrador, Vendedor e Financeiro
- Dashboard com indicadores
- Clientes / passageiros
- Destinos
- Pacotes turísticos
- Saídas com controle de vagas
- Reservas com status: pré-reserva, confirmada, paga e cancelada
- Passageiros por reserva
- Pagamentos, sinal, parcelas e saldo automático
- Voucher de viagem para imprimir ou salvar em PDF
- Contrato de viagem para imprimir ou salvar em PDF
- Leads da landing comercial
- Relatórios de vendas, recebidos, pacotes e contas a receber
- Configurações da agência
- Landing page pública integrada ao WhatsApp

## Instalação no ambiente de teste

[Guia detalhado de instalação e homologação](docs/INSTALACAO.md) (banco vazio, configuração local, administrador fictício e checklist).

1. Prepare um ambiente PHP e MySQL/MariaDB compatível com os requisitos do projeto.
2. Crie um banco vazio exclusivamente para teste e revise [database/schema.sql](database/schema.sql) antes de importá-lo. O arquivo contém estrutura selecionada; ajustes e dados iniciais podem ser necessários.
3. Copie `config/db.example.php` para `config/db.php` e configure as credenciais localmente. Não comite o arquivo de configuração real.
4. Configure a raiz pública conforme a estrutura da aplicação e valide autenticação, permissões e os módulos antes de qualquer implantação.
5. Crie os usuários iniciais por um procedimento administrativo seguro; não reutilize credenciais de demonstração.

## Acesso inicial

A importação não inclui contas pré-configuradas nem dados iniciais de produção. Crie usuários autorizados no ambiente de teste e defina senhas próprias.

## Publicação sugerida

Subdomínio sugerido:

```text
turismo.bacuridigital.com
```

A landing pública fica em:

```text
landing-page.php
```

O painel administrativo começa em:

```text
login.php
```

## Próximos patches recomendados

- Multiempresa/SaaS com planos FREE/PRO
- Upload real de imagem dos destinos
- Geração de PDF server-side com Dompdf
- Integração com e-mail
- Checklist de embarque
- Mapa de assentos do ônibus/van
- Controle de fornecedores: hotel, transporte, guia e restaurantes
- Comissão de vendedores
- Notificações automáticas por WhatsApp

## Validação automatizada

O GitHub Actions verifica a sintaxe dos arquivos PHP versionados com PHP 8.4. Essa checagem não executa a aplicação, não acessa banco de dados e não realiza deploy. A instalação e os fluxos de negócio precisam de homologação separada.

O [workflow de schema MariaDB](https://github.com/domgaga79/turismo-express/actions/workflows/schema-check.yml) verifica a importação das 10 tabelas em banco descartável, sem dados reais, além da ausência de contas iniciais. Consulte o status da execução antes de considerar a estrutura validada.

O [workflow de autenticação HTTP](https://github.com/domgaga79/turismo-express/actions/workflows/auth-check.yml) verifica login, CSRF, usuário inativo, renovação de sessão, painel e logout em PHP e MariaDB descartáveis. Não realiza deploy nem substitui a homologação dos módulos.

## Acesso fácil à demonstração

No ambiente de teste isolado, defina a variável `BACURI_DEMO=1` para exibir e preencher automaticamente o acesso de exemplo. O usuário deve existir no banco de demonstração; essa opção não cria contas nem muda senhas. Os dados de exemplo não devem ser usados em produção. Sem a variável, os campos ficam vazios.

O workflow de autenticação permite gerar novas capturas pela opção **Run workflow**, usando um banco descartável e uma conta fictícia.

## Telas do sistema

Capturas reais geradas em homologação isolada, com registros inteiramente fictícios. O login de demonstração é preenchido automaticamente somente quando o modo de teste está habilitado.

### Painel principal

![Painel principal — turismo-express](docs/screenshots/dashboard.jpg)

### Destinos turísticos

![Destinos turísticos — turismo-express](docs/screenshots/destinos.jpg)

### Pacotes turísticos

![Pacotes turísticos — turismo-express](docs/screenshots/pacotes.jpg)

### Reservas

![Reservas — turismo-express](docs/screenshots/reservas.jpg)

### Pagamentos

![Pagamentos — turismo-express](docs/screenshots/pagamentos.jpg)

### Acesso de demonstração

![Acesso de demonstração — turismo-express](docs/screenshots/login.jpg)

[Execução que gerou as capturas](https://github.com/domgaga79/turismo-express/actions/runs/50483487395).

[Execução das telas operacionais](https://github.com/domgaga79/turismo-express/actions/runs/50483935325).


<!-- BACURI-COPYRIGHT-BEGIN -->

## Direitos autorais e licenciamento

**Copyright (c) 2026 Bacuri Digital - Iuri Abreu Garcia.**

Todos os direitos reservados sobre o codigo
proprietario de titularidade de seus autores.

O uso comercial do codigo proprietario depende
de autorizacao expressa ou licenciamento.

Consulte [Direitos autorais](COPYRIGHT.md).

Licencas de terceiros e direitos anteriormente
concedidos permanecem respeitados.

**Contratacao e demonstracoes:**
https://bacuridigital.com

<!-- BACURI-COPYRIGHT-END -->
