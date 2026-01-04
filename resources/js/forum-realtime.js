document.addEventListener("DOMContentLoaded", () => {
    const threadId = document
        .querySelector("meta[name='thread-id']")
        ?.getAttribute("content");

    if (!threadId || !window.Echo) return;

    window.Echo.channel(`thread.${threadId}`).listen(".new-comment", (e) => {
        appendComment(e);
    });

    function appendComment(data) {
        const list = document.querySelector(".comment-list");
        if (!list) return;

        const html = `
        <div class="chat">
            <img class="avatar" src="https://i.pravatar.cc/100">
            <div class="bubble">
                <div class="comment-meta">
                    <span class="name">${data.user.name}</span>
                    <span class="time">${data.created_at}</span>
                </div>
                <p>${data.content}</p>
            </div>
        </div>
        `;

        list.insertAdjacentHTML("beforeend", html);
    }
});
