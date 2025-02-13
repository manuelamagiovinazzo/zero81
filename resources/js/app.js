import { createApp, ref } from "vue";

// Definiamo il componente della chat
const ChatApp = {
    setup() {
        const messages = ref([
            { text: "Ciao! Scrivi 'start' per iniziare la chat. 😊", type: "bot" }
        ]);
        const userInput = ref("");

        const sendMessage = async (message = null) => {
            const userText = message || userInput.value.trim();
            if (!userText) return;

            // Aggiungiamo il messaggio dell'utente alla chat
            messages.value.push({ text: userText, type: "user" });

            try {
                // Inviamo il messaggio all'API di Laravel
                let response = await fetch("/api/bot", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ message: userText })
                });

                let data = await response.json();

                // Aggiungiamo la risposta del bot alla chat
                messages.value.push({ text: data.message, type: "bot" });

                // Se ci sono pulsanti, li mostriamo come opzioni cliccabili
                if (data.buttons) {
                    messages.value.push({ buttons: data.buttons, type: "buttons" });
                }
            } catch (error) {
                console.error("Errore nella comunicazione con il bot:", error);
                messages.value.push({ text: "Errore nella connessione al server. Riprova più tardi.", type: "bot" });
            }

            userInput.value = "";
        };

        return { messages, userInput, sendMessage };
    },
    template: `
        <div class="chat-container">
            <div v-for="msg in messages" :key="msg.text" class="message" :class="msg.type">
                <p v-if="msg.type === 'bot'"><strong>Bot:</strong> {{ msg.text }}</p>
                <p v-if="msg.type === 'user'"><strong>Tu:</strong> {{ msg.text }}</p>
                
                <div v-if="msg.type === 'buttons'" class="buttons">
                    <button v-for="btn in msg.buttons" :key="btn" @click="sendMessage(btn)">
                        {{ btn }}
                    </button>
                </div>
            </div>

            <div class="input-area">
                <input v-model="userInput" @keyup.enter="sendMessage" placeholder="Scrivi qui...">
                <button @click="sendMessage">Invia</button>
            </div>
        </div>
    `
};

// Creiamo e montiamo l'istanza di Vue
createApp(ChatApp).mount("#chat");