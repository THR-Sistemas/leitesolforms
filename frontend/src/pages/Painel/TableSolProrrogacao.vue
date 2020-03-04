<template>
	<!-- <v-card light>
		<v-toolbar
			flat
			color="grey lighten-3"
			height="70"
		>
			<v-toolbar-title color="panelHeader">
				<v-layout
					align-center
					justify-space-between
				>
					<span class="primary--text">Solicitações de Prorrogação</span>
				</v-layout>
			</v-toolbar-title>
			<v-spacer />
		</v-toolbar> -->
	<div>
		<h2 class="headline mb-4 primary--text">
			Solicitações de Prorrogação
		</h2>

		<v-data-iterator
			:items="items"
			:options.sync="meta.options"
			:server-items-length="meta.totalItems"
			no-data-text="Nenhum item disponível para exibição"
			no-results-text="Nenhum item disponível para exibição"
			disable-sort
			:footer-props="{ 'items-per-page-options': [10] }"
		>
			<template v-slot:item="{ item }">
				<v-card class="mb-4">
					<v-card-text class="px-2">
						<v-row class="ma-0 mb-4">
							<v-col class="pa-0 px-2">
								<!-- <strong>ID</strong> -->
								<!-- <div>{{ item.ID_SOL_PRORROGACAO }}</div> -->
								<v-text-field
									v-model="item.ID_SOL_PRORROGACAO"
									label="ID"
									filled
									hide-details
									disabled
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<!-- <strong>CNPJ</strong> -->
								<!-- <div>{{ item.CNPJ }}</div> -->
								<v-text-field
									v-model="item.CNPJ"
									label="CNPJ"
									filled
									hide-details
									disabled
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<!-- <strong>Nota fiscal</strong> -->
								<!-- <div>{{ item.NOTA_FISCAL }}</div> -->
								<v-text-field
									v-model="item.NOTA_FISCAL"
									label="Nota Fiscal"
									filled
									hide-details
									disabled
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<!-- <strong>Motivo</strong> -->
								<!-- <div>
									<v-chip
										small
										outlined
										label
										color="info"
										class="text-uppercase"
									>
										{{ item.NOME_MOTIVO_SOL_PRORROGACAO }}
									</v-chip>
								</div> -->
								<v-text-field
									v-model="item.NOME_MOTIVO_SOL_PRORROGACAO"
									label="Motivo"
									filled
									hide-details
									disabled
								/>
							</v-col>
						</v-row>
						<v-row class="ma-0 mb-4">
							<v-col class="pa-0 px-2">
								<!-- <strong>Contato</strong> -->
								<!-- <div>{{ item.CONTATO }}</div> -->
								<v-text-field
									v-model="item.CONTATO"
									label="Contato"
									filled
									hide-details
									disabled
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<!-- <strong>Telefone</strong> -->
								<!-- <div>{{ item.TELEFONE }}</div> -->
								<v-text-field
									v-model="item.TELEFONE"
									label="Telefone"
									filled
									hide-details
									disabled
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<!-- <strong>E-mail</strong> -->
								<!-- <div>{{ item.EMAIL }}</div> -->
								<v-text-field
									v-model="item.EMAIL"
									label="E-mail"
									filled
									hide-details
									disabled
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<!-- <strong>Criada em</strong> -->
								<!-- <div>{{ item.CREATED_AT }}</div> -->
								<v-text-field
									v-model="item.CREATED_AT"
									label="Criada em"
									filled
									hide-details
									disabled
								/>
							</v-col>
						</v-row>
						<v-row class="ma-0">
							<v-col class="pa-0 px-2">
								<!-- <strong>Observação</strong> -->
								<v-layout align-center>
									<v-text-field
										filled
										hide-details
										label="Observação"
										placeholder="digite uma observação para o atendimento"
									/>
									<v-btn
										class="ml-4"
										color="primary"
									>
										Finalizar
									</v-btn>
								</v-layout>
							</v-col>
						</v-row>
					</v-card-text>
				</v-card>
			<!-- <v-list-item two-line>
					<v-list-item-content>
						<v-list-item-title>Two-line item</v-list-item-title>
						<v-list-item-subtitle>Secondary text</v-list-item-subtitle>
					</v-list-item-content>
				</v-list-item> -->
			</template>

			<template v-slot:footer.page-text="{ pageStart, pageStop, itemsLength }">
				<div class="py-5">
					Registro {{ pageStart }} à {{ pageStop }} de {{ itemsLength }}
				</div>
			</template>
		</v-data-iterator>
	<!-- <v-data-table
			:headers="meta.headers"
			:items="items"
			:options.sync="meta.options"
			:server-items-length="meta.totalItems"
			no-data-text="Nenhum item disponível para exibição"
			no-results-text="Nenhum item disponível para exibição"
			disable-sort
			:footer-props="{ 'items-per-page-options': [10] }"
		>
			<template v-slot:item="{ item }">
				<tr>
					<td>{{ item.ID_SOL_PRORROGACAO }}</td>
					<td>{{ item.CNPJ }}</td>
					<td>{{ item.NOTA_FISCAL }}</td>
					<td>{{ item.CONTATO }}</td>
					<td>{{ item.TELEFONE }}</td>
					<td>{{ item.EMAIL }}</td>
					<td>
						<v-chip
							small
							outlined
							label
							color="info"
							class="text-uppercase"
						>
							{{ item.NOME_MOTIVO_SOL_PRORROGACAO }}
						</v-chip>
					</td>
					<td>{{ new Date(item.CREATED_AT).toLocaleDateString('pt-BR', { hour: 'numeric', minute: 'numeric', second: 'numeric' }) }}</td>
				</tr>
			</template>
			<template v-slot:footer.page-text="{ pageStart, pageStop, itemsLength }">
				<div class="py-5">
					Registro {{ pageStart }} à {{ pageStop }} de {{ itemsLength }}
				</div>
			</template>
		</v-data-table> -->
	<!-- </v-card> -->
	</div>
</template>

<script>
	import api from '../../services/api';

	export default {
		data() {
			return {
				meta: {
					headers: [
						{ value: 'ID_SOL_PRORROGACAO', text: 'ID' },
						{ value: 'CNPJ', text: 'CNPJ' },
						// { value: 'NOTA_FISCAL', text: 'NOTA FISCAL' },
						{ value: 'CONTATO', text: 'CONTATO' },
						{ value: 'TELEFONE', text: 'TELEFONE' },
						{ value: 'EMAIL', text: 'E-MAIL' },
						{ value: 'NOME_MOTIVO_SOL_PRORROGACAO', text: 'MOTIVO' },
						{ value: 'JUSTIFICATIVA', text: 'JUSTIFICATIVA' },
						{ value: 'CREATED_AT', text: 'CRIADA EM' }
					],
					totalItems: 0,
					options: {}
				},

				items: []
			};
		},

		watch: {
			'meta.options': 'fetchItems'
		},

		methods: {
			async fetchItems() {
				try {
					const { page } = this.meta.options;
					const response = await api.getSolProrrogacao(page);
					const { data, total } = response.data;

					this.meta.totalItems = total;
					this.items = data;
				} catch (error) {
					console.log(error);
				}
			}
		}
	};
</script>