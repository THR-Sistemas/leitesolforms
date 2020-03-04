<template>
	<v-app>
		<v-app-bar
			v-if="$root.user"
			app
			color="primary"
			dark
		>
			<v-toolbar-title class="mr-4">
				Leitesol Atendimento
			</v-toolbar-title>

			<v-btn
				text
				to="/painel-solprorrogacao"
			>
				Sol. Prorrogação
			</v-btn>
			<v-btn
				text
				to="/painel-solpagamento"
			>
				Sol. Pag. Devolução
			</v-btn>
			<v-btn
				text
				to="/painel-solprotesto"
			>
				Aviso de Protesto
			</v-btn>
			<v-btn
				text
				to="/painel-rca"
			>
				RCA
			</v-btn>

			<v-spacer />

			<v-layout
				align-center
				justify-end
			>
				<span>{{ $root.user.NOME }}</span>
				<v-btn
					outlined
					small
					class="ml-4"
					@click="logout"
				>
					Sair
				</v-btn>
			</v-layout>
		</v-app-bar>
		<v-content :class="{'wrapper': $root.user !== null}">
			<v-container fluid>
				<v-snackbar
					v-model="messageData.show"
					:color="messageData.color"
					:timeout="messageData.timeout"
					top
				>
					{{ messageData.text }}
					<v-btn
						icon
						color="white"
						@click="messageData.show = false"
					>
						<v-icon>mdi-close</v-icon>
					</v-btn>
				</v-snackbar>

				<router-view />
			</v-container>
		</v-content>
	</v-app>
</template>

<script>
	export default {
		data() {
			return {
				messageData: {
					text: null,
					timeout: 5000,
					color: 'success',
					show: false
				}
			};
		},

		created() {
			this.$root.$on('message', data => {
				this.messageData = Object.assign({}, this.messageData, data, { show: true });
			});
		},

		methods: {
			logout() {
				localStorage.removeItem('USER');
				this.$root.user = null;
				this.$router.push('/login');
			}
		}
	};
</script>

<style>
    html, body, #app {
        height: 100%;
        background: #e7e7e7;
    }

    .wrapper {
        /* padding: 80px 0 20px !important; */
        /* padding: 20px !important; */
    }
</style>