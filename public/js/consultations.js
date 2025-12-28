document.addEventListener("DOMContentLoaded", function () {
    // Ambil query parameter dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const consultationId = urlParams.get("consultation_id");

    if (consultationId) {
        // Simpan di localStorage supaya Chatify bisa pakai
        localStorage.setItem("consultation_id", consultationId);

        // Optional: ubah header chat
        const chatHeader = document.querySelector(".messenger-header-title");
        if (chatHeader) {
            chatHeader.textContent = "Chat Konsultasi #" + consultationId;
        }
    }
});
