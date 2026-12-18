# Turismo Express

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

## Instalação

1. Envie a pasta `turismo-express` para o servidor.
2. Crie um banco MySQL/MariaDB, por exemplo: `bacuridi_turismo`.
3. Importe o arquivo `install.sql` no phpMyAdmin.
4. Edite `config/db.php` com os dados reais do banco:
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
5. Acesse `login.php`.

## Acesso inicial

- E-mail: `admin@turismo.local`
- Senha: `Admin@123`

Após instalar, altere a senha pelo módulo Usuários.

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
