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
					<span class="primary--text">Painel de administração</span>
				</v-layout>
			</v-toolbar-title>
			<v-spacer />
		</v-toolbar>

		<v-tabs
			v-model="activeTab"
			grow
		>
			<v-tab key="tab-solprorrogacao">
				Sol. de Prorrogação
			</v-tab>
			<v-tab key="tab-solpagamento">
				Sol. de Devolução de Pagamento
			</v-tab>
			<v-tab key="tab-solprotesto">
				Avisos de Protestos Recebidos
			</v-tab>
			<v-tab key="tab-rca">
				RCA's
			</v-tab>
		</v-tabs>

		<v-tabs-items v-model="activeTab">
			<v-tab-item>
				<table-sol-prorrogacao />
			</v-tab-item>
			<v-tab-item>
				<table-sol-pagamento />
			</v-tab-item>
			<v-tab-item>
				<table-sol-protesto />
			</v-tab-item>
			<v-tab-item>
				<table-r-c-a />
			</v-tab-item>
		</v-tabs-items>
	</v-card>
</template>

<script>
	import TableSolProrrogacao from './TableSolProrrogacao.vue';
	import TableSolPagamento from './TableSolPagamento.vue';
	import TableSolProtesto from './TableSolProtesto.vue';
	import TableRCA from './TableRCA.vue';

	export default {
		components: { TableSolProrrogacao, TableSolPagamento, TableSolProtesto, TableRCA },

		data() {
			return {
				activeTab: 'tab-solprorrogacao'
			};
		}
	};
</script>