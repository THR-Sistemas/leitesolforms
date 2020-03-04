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
					<span class=" primary--text">RCA</span>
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
					<td>{{ item.ID_RCA }}</td>
					<td>{{ item.EMPRESA }}</td>
					<!-- <td>{{ item.ENDERECO }}</td> -->
					<!-- <td>{{ item.CIDADE }}</td> -->
					<!-- <td>{{ item.ESTADO }}</td> -->
					<td>{{ item.RESPONSAVEL_COMERCIAL }}</td>
					<td>{{ item.TELEFONE_CELULAR }}</td>
					<td>{{ item.TELEFONE_FIXO }}</td>
					<!-- <td>{{ item.MARCAS_REPRESENTADAS }}</td> -->
					<td>{{ item.REGIAO_ATUACAO }}</td>
					<!-- <td>
						<a :href="`${$root.config.CURRICULUM_APRESENTACAO_UPLOAD_PATH}/${item.FILE_CURRICULUM_APRESENTACAO}`">
							{{ item.FILE_CURRICULUM_APRESENTACAO }}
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
						{ value: 'ID_RCA', text: 'ID' },
						{ value: 'EMPRESA', text: 'EMPRESA' },
						// { value: 'ENDERECO', text: 'ENDEREÇO' },
						// { value: 'CIDADE', text: 'CIDADE' },
						// { value: 'ESTADO', text: 'ESTADO' },
						{ value: 'RESPONSAVEL_COMERCIAL', text: 'RESPONSÁVEL COMERCIAL' },
						{ value: 'TELEFONE_CELULAR', text: 'TELEFONE CELULAR' },
						{ value: 'TELEFONE_FIXO', text: 'TELEFONE FIXO' },
						// { value: 'MARCAS_REPRESENTADAS', text: 'MARCAS REPRESENTADAS' },
						{ value: 'REGIAO_ATUACAO', text: 'REGIÃO DE ATUACAO' },
						// { value: 'FILE_CURRICULUM_APRESENTACAO', text: 'ANEXO' },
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
					const response = await api.getRCA(page);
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