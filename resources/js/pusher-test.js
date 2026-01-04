import { createApp } from "vue";
import "./bootstrap"; // pakai Echo global

createApp({
    mounted() {
        window.Echo.channel("my-channel")
            .listen(".my-event", (e) => {
                console.log(e.message);
            });
    },
}).mount("#app");
