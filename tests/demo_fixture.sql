-- Dados totalmente ficticios. Somente banco descartavel de CI.
INSERT INTO destinos(nome,cidade,estado,pais) VALUES ('Chapada Diamantina Demo','Lencois','BA','Brasil'),('Litoral Demo','Salvador','BA','Brasil');
SET @destino=(SELECT MIN(id) FROM destinos);
INSERT INTO pacotes(destino_id,titulo,slug,valor_base,duracao_dias) VALUES (@destino,'Roteiro de natureza Demo','natureza-demo',890,3),(@destino,'Fim de semana Demo','fim-de-semana-demo',520,2);

INSERT INTO clientes (nome,email,cidade) VALUES ('Cliente Demo A','cliente-a@example.invalid','Cidade Demo'),('Cliente Demo B','cliente-b@example.invalid','Cidade Demo');
SET @p=(SELECT MIN(id) FROM pacotes);
SET @c=(SELECT MIN(id) FROM clientes);
SET @c2=(SELECT MAX(id) FROM clientes);
INSERT INTO saidas (pacote_id,data_saida,data_retorno,vagas_total) VALUES (@p,DATE_ADD(CURRENT_DATE,INTERVAL 15 DAY),DATE_ADD(CURRENT_DATE,INTERVAL 18 DAY),24);
SET @saida=(SELECT MIN(id) FROM saidas);
INSERT INTO reservas (codigo,cliente_id,saida_id,quantidade,valor_unitario,valor_total,status) VALUES ('DEMO-R01',@c,@saida,2,890,1780,'CONFIRMADA'),('DEMO-R02',@c2,@saida,1,890,890,'PRE_RESERVA');
SET @r=(SELECT MIN(id) FROM reservas);
INSERT INTO pagamentos (reserva_id,valor,metodo,data_pagamento) VALUES (@r,500,'PIX',CURRENT_DATE);
