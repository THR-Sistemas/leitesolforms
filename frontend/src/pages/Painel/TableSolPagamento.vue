<template>
	<v-card light>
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
					<span class=" primary--text">Solicitações de Pagamento de Devolução</span>
				</v-layout>
			</v-toolbar-title>
			<v-spacer />
		</v-toolbar>
		<v-data-table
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
					<td>{{ item.ID_SOL_PAGAMENTO }}</td>
					<!-- <td>{{ item.NOTA_FISCAL }}</td> -->
					<!-- <td>{{ item.DATA_EMISSAO }}</td> -->
					<!-- <td>{{ item.VALOR }}</td> -->
					<td>{{ item.CNPJ }}</td>
					<td>{{ item.CONTATO }}</td>
					<td>{{ item.TELEFONE }}</td>
					<td>{{ item.EMAIL }}</td>
					<!-- <td>{{ item.BANCO }}</td> -->
					<!-- <td>{{ item.AGENCIA }}</td> -->
					<!-- <td>{{ item.CONTA_CORRENTE }}</td> -->
					<!-- <td>
						<a :href="`${$root.config.NFD_UPLOAD_PATH}/${item.FILE_NFD}`">
							{{ item.FILE_NFD }}
						</a>
					</td> -->
					<td>{{ new Date(item.CREATED_AT).toLocaleDateString('pt-BR', { hour: 'numeric', minute: 'numeric', second: 'numeric' }) }}</td>
				</tr>
			</template>
			<template v-slot:footer.page-text="{ pageStart, pageStop, itemsLength }">
				<div class="py-5">
					Registro {{ pageStart }} à {{ pageStop }} de {{ itemsLength }}
				</div>
			</template>
		</v-data-table>
	</v-card>
</template>

<script>
	import api from '../../services/api';

	export default {
		data() {
			return {
				meta: {
					headers: [
						{ value: 'ID_SOL_PAGAMENTO', text: 'ID' },
						// { value: 'NOTA_FISCAL', text: 'NOTA FISCAL' },
						// { value: 'DATA_EMISSAO', text: 'DATA DE EMISSÃO' },
						// { value: 'VALOR', text: 'VALOR' },
						{ value: 'CNPJ', text: 'CNPJ' },
						{ value: 'CONTATO', text: 'CONTATO' },
						{ value: 'TELEFONE', text: 'TELEFONE' },
						{ value: 'EMAIL', text: 'E-MAIL' },
						// { value: 'BANCO', text: 'BANCO' },
						// { value: 'AGENCIA', text: 'AGÊNCIA' },
						// { value: 'CONTA_CORRENTE', text: 'CONTA CORRENTE' },
						// { value: 'FILE_NFD', text: 'ANEXO' },
						{ value: 'CREATED_AT', text: 'CRIADO EM' }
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
					const response = await api.getSolPagamento(page);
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