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
					<td>{{ item.CNPJ }}</td>
					<td>{{ item.CONTATO }}</td>
					<td>{{ item.TELEFONE }}</td>
					<td>{{ item.EMAIL }}</td>
					<td>{{ new Date(item.CREATED_AT).toLocaleDateString('pt-BR', { hour: 'numeric', minute: 'numeric', second: 'numeric' }) }}</td>
					<td>
						<v-btn
							color="primary"
							text
							:to="`/painel-solpagamento/${item.ID_SOL_PAGAMENTO}`"
						>
							Ver Detalhes
						</v-btn>
					</td>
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
	import api from '../../../services/api';

	export default {
		data() {
			return {
				meta: {
					headers: [
						{ value: 'ID_SOL_PAGAMENTO', text: 'ID', width: 1 },
						{ value: 'CNPJ', text: 'CNPJ', width: 1 },
						{ value: 'CONTATO', text: 'CONTATO' },
						{ value: 'TELEFONE', text: 'TELEFONE' },
						{ value: 'EMAIL', text: 'E-MAIL' },
						{ value: 'CREATED_AT', text: 'CRIADA EM', width: 1 },
						{ value: '', text: '', width: 1 }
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
					const response = await api.getSolPagamentoList(page);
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