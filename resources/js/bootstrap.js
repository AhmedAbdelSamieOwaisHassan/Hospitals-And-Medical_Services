import axios from "axios";
import Echo from "laravel-echo";
import Pusher from "pusher-js";
window.axios = axios;
window.Pusher = Pusher;

window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

window.Echo = new Echo({
    broadcaster: "pusher",
    key: "bbbd7edcbaf694e6c909",
    cluster: "mt1",
    forceTLS: true,
});

// var channel = Echo.channel("my-channel");
// channel.listen(".my-event", function (data) {
//     alert(JSON.stringify(data));
// });
