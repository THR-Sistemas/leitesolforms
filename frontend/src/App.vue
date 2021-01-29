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
        <v-content>
            <v-container fluid>
                <v-snackbar
                    v-model="messageData.show"
                    :color="messageData.color"
                    :timeout="messageData.timeout"
                    top
                    style="margin-top:80px"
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

                <v-dialog
                    v-model="showLoader"
                    persistent
                    width="300"
                >
                    <v-alert
                        class="mb-0"
                    >
                        Processando requisição...
                        <v-progress-linear
                            indeterminate
                            color="primary"
                            class="mb-0"
                        />
                    </v-alert>
                </v-dialog>
            </v-container>
        </v-content>
    </v-app>
</template>

<script>
    import { api } from './services/api';

    export default {
        data() {
            return {
                messageData: {
                    text: null,
                    timeout: 5000,
                    color: 'success',
                    show: false
                },
                showLoader: false
            };
        },

        created() {
            this.$root.$on('message', data => {
                this.messageData = Object.assign({}, this.messageData, data, { show: true });
            });

            api.interceptors.request.use(async request => {
                this.showLoader = true;

                return request;
            }, error => {
                this.showLoader = false;

                return Promise.reject(error);
            });

            api.interceptors.response.use(response => {
                this.showLoader = false;

                return response;
            }, error => {
                this.showLoader = false;

                return Promise.reject(error);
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

	table th, table td {
		white-space: nowrap;
	}
</style>