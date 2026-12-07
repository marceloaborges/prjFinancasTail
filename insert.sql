INSERT INTO `roles` 
	(`id`, `name`, `description`, `created_at`, `updated_at`) 
VALUES 
	(NULL, 'Admin', 'Perfil Master', '2024-03-28 07:01:17', NULL);

INSERT INTO `users` 
	(`id`, `name`, `email`, `password`, `active`, `access`) 
VALUES
	(1, 'Marcelo Borges', 'marcelo@timastertec.com.br', '$2y$12$vbTxwBurkwwKLomQLHo7q.C2mSHOuuz35KyJ/v5MPjG8Qxmu9p3zu', 1, 1);

INSERT INTO `role_user` (`id`, `role_id`, `created_at`, `updated_at`, `user_id`) VALUES (NULL, '1', '2024-03-28 07:09:32', '2024-03-28 07:09:32', '1');

INSERT INTO 
	`log_tipos` (`id`, `descricao`) 
VALUES 
	(1, 'SUCCESS'),
	(2, 'INFO'),
	(3, 'WARNING'),
	(4, 'ERROR');

INSERT INTO `forma_pagtos` 
	(`id`, `descricao`, `active`, `user_add`, `user_upd`, `created_at`, `updated_at`) 
VALUES 
	(NULL, 'Dinheiro', '1', '1', NULL, '2026-10-24 10:38:42', NULL),
	(NULL, 'Pix', '1', '1', NULL, '2026-10-24 10:38:42', NULL),
	(NULL, 'Cartão Crédito', '1', '1', NULL, '2026-10-24 10:38:42', NULL),
	(NULL, 'Cartão Débito', '1', '1', NULL, '2026-10-24 10:38:42', NULL),
	(NULL, 'Transferência', '1', '1', NULL, '2026-10-24 10:38:42', NULL),
	(NULL, 'Boleto', '1', '1', NULL, '2026-10-24 10:38:42', NULL);

INSERT INTO `plano_conta_tipos` 
	(`id`, `descricao`, `active`, `user_add`, `user_upd`, `created_at`, `updated_at`) 
VALUES 
	(NULL, 'PF', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'PJ', '1', '1', NULL, '2026-10-24 10:40:43', NULL);

INSERT INTO `operacoes` 
	(`id`, `descricao`, `active`, `user_add`, `user_upd`, `created_at`, `updated_at`) 
VALUES 
	(NULL, 'Crédito', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Débito', '1', '1', NULL, '2026-10-24 10:40:43', NULL);


INSERT INTO `conta_tipos` 
	(`id`, `descricao`, `active`, `user_add`, `user_upd`, `created_at`, `updated_at`) 
VALUES 
	(NULL, 'Carteira', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Corrente', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Digital', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Empresarial', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Poupança', '1', '1', NULL, '2026-10-24 10:40:43', NULL);


INSERT INTO `plano_conta_classificacoes` 
	(`id`, `descricao`, `active`, `user_add`, `user_upd`, `created_at`, `updated_at`) 
VALUES 
	(NULL, 'Receitas de Serviços', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Receitas de Vendas', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Outras Receitas', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Despesas Fixas', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Despesas Variáveis', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Despesas Financeiras', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Investimentos', '1', '1', NULL, '2026-10-24 10:40:43', NULL), 
	(NULL, 'Transferências', '1', '1', NULL, '2026-10-24 10:40:43', NULL),
	(NULL, 'Despesas Operacionais', '1', '1', NULL, '2026-10-24 10:40:43', NULL),
	(NULL, 'Despesas Administrativas', '1', '1', NULL, '2026-10-24 10:40:43', NULL),
	(NULL, 'Despesas com Pessoal', '1', '1', NULL, '2026-10-24 10:40:43', NULL);

