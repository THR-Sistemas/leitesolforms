<template>
	<v-app>
		<v-content class="wrapper">
			<v-container fluid>
				<v-row>
					<v-col
						cols="6"
						offset="3"
					>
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
					</v-col>
				</v-row>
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
		}
	};
</script>

<style>
    html, body, #app {
        height: 100%;
        background: #e7e7e7;
    }

    .wrapper {
        padding: 20px !important;
    }
</style>