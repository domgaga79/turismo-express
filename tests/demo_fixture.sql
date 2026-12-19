-- Dados totalmente ficticios. Somente banco descartavel de CI.
INSERT INTO destinos(nome,cidade,estado,pais) VALUES ('Chapada Diamantina Demo','Lencois','BA','Brasil'),('Litoral Demo','Salvador','BA','Brasil');
SET @destino=(SELECT MIN(id) FROM destinos);
INSERT INTO pacotes(destino_id,titulo,slug,valor_base,duracao_dias) VALUES (@destino,'Roteiro de natureza Demo','natureza-demo',890,3),(@destino,'Fim de semana Demo','fim-de-semana-demo',520,2);
