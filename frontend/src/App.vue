<template>
	<v-app>
		<v-content class="wrapper">
			<v-container fluid>
				<v-row>
					<v-col
						cols="6"
						offset="3"
					>
						<router-view />
					</v-col>
				</v-row>
			</v-container>
		</v-content>
	</v-app>
</template>

<script>
	export default {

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