import "./bootstrap";

window.Echo.channel("messages").listen("NewMessage", (e) => {
    alert(e.message);
});
