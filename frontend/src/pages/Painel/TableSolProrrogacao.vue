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
								<v-text-field
									:value="item.ID_SOL_PRORROGACAO"
									label="ID"
									outlined
									hide-details
									readonly
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<v-text-field
									:value="item.CNPJ"
									label="CNPJ"
									outlined
									hide-details
									readonly
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<v-text-field
									:value="item.NOTA_FISCAL"
									label="Nota Fiscal"
									outlined
									hide-details
									readonly
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<v-text-field
									:value="item.NOME_MOTIVO_SOL_PRORROGACAO"
									label="Motivo"
									outlined
									hide-details
									readonly
								/>
							</v-col>
						</v-row>
						<v-row class="ma-0 mb-4">
							<v-col class="pa-0 px-2">
								<v-text-field
									:value="item.CONTATO"
									label="Contato"
									outlined
									hide-details
									readonly
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<v-text-field
									:value="item.TELEFONE"
									label="Telefone"
									outlined
									hide-details
									readonly
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<v-text-field
									:value="item.EMAIL"
									label="E-mail"
									outlined
									hide-details
									readonly
								/>
							</v-col>
							<v-col class="pa-0 px-2">
								<v-text-field
									:value="new Date(item.CREATED_AT).toLocaleDateString('pt-BR', { hour: 'numeric', minute: 'numeric', second: 'numeric' })"
									label="Criada em"
									outlined
									hide-details
									readonly
								/>
							</v-col>
						</v-row>
						<v-row class="ma-0">
							<v-col class="pa-0 px-2">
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
										Finalizar Atendimento
									</v-btn>
								</v-layout>
							</v-col>
						</v-row>
					</v-card-text>
				</v-card>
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