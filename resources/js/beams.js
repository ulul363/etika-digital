const beamsClient = new PusherPushNotifications.Client({
    instanceId: "98e14c8a-6a50-45c6-912e-fc64cabd999c",
});

beamsClient
    .start()
    .then(() => {
        const userId = window.Laravel.userId; // misal kamu passing auth user id ke JS
        return beamsClient.addDeviceInterest("chat-message-" + userId);
    })
    .then(() => console.log("Beams registered for user"))
    .catch(console.error);
