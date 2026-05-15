<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { onMounted, ref, watch } from 'vue';
import { store } from '@/routes/chat';

// import { onMounted, ref } from 'vue';
// import { useForm } from '@inertiajs/vue3';

// const props = defineProps(['messages', 'receiver']);
// const allMessages = ref(props.messages);

// onMounted(() => {
//     // Mendengarkan channel privat
//     window.Echo.private(`chat.${props.auth.user.id}`)
//         .listen('MessageSent', (e) => {
//             allMessages.value.push(e.message);
//         });
// });

// const form = useForm({
//     message: '',
//     receiver_id: props.receiver.id
// });

// const submit = () => {
//     form.post('/messages', {
//         onSuccess: () => {
//             allMessages.value.push({ ...form.data, user_id: props.auth.user.id });
//             form.reset('message');
//         }
//     });
// };


defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'ChatBot AI',
                href: '/chat',
            },
        ],
    },
});

interface User {
    id: number | string;
    name: string;
    email: string;
    // tambahkan field lain jika perlu, misal: avatar: string;
}

interface Data {
    message: string;
    user_id: string; // Biasanya di database menggunakan ID
}

const props = defineProps<{
    messages: Data[];
    authUser: User; // Gunakan interface User di sini
    receiver_id: User[]; // Gunakan interface User di sini
}>();
const allMessages = ref([...props.messages]);

const form = useForm({
    message: '',
    receiver_id: props.receiver_id[0].id, // ID pengirim adalah user yang login
});
console.log(props.receiver_id[0].id);

watch(() => props.messages, (newMessages) => {
    allMessages.value = [...newMessages];
}, { deep: true });

const formatContent = (content: string) => {
    try {
        const parsed = JSON.parse(content);

        return parsed.value || content;
    } catch {
        // Jika bukan JSON, kembalikan teks asli
        return content;
    }
};

onMounted(() => {
    // Gunakan pengecekan yang lebih simpel
    const echo = (window as any).Echo;

    if (echo) {
        console.log("Echo siap, mencoba subscribe...");

        echo.private(`chat.${props.authUser.id}`)
            .listen('MessageSent', (e: any) => {
                console.log("Pesan Masuk!", e);

                if (e.message) {
                    allMessages.value.push(e.message);
                }
            })
            .error((err: any) => {
                console.error("Gagal subscribe channel:", err);
            });
    }
});

const submit = () => {
    console.log('Fungsi submit terpanggil tanpa reload!');

    form.post(store().url, {
        preserveScroll: true,
        onSuccess: () => {
            // Tambahkan pesan yang baru dikirim ke array lokal agar langsung muncul
            // allMessages.value.push({
            //     message: form.message,
            //     user_id: props.authUser.id
            // });
            form.reset('message');
        },
    });
};
</script>

<template>
    <!-- Chat Display -->
    <div ref="chatContainer" class="flex-1 overflow-y-auto space-y-4 mb-4 p-6">
        <!-- Contoh mapping pesan (Jika data dikirim dari backend) -->
        <div v-for="(msg, index) in allMessages" :key="index"
            :class="msg.user_id === props.authUser.id ? 'text-right' : 'text-left'">
            <div :class="msg.user_id === props.authUser.id ? 'bg-blue-600' : 'bg-gray-700'"
                class="inline-block p-3 rounded-lg max-w-md">
                {{ formatContent(msg.message) }}
            </div>
        </div>
    </div>

    <!-- Input Area -->
    <form @submit.prevent="submit" class="flex gap-2 p-6">
        <input v-model="form.message" type="text" placeholder="Tanya sesuatu..."
            class="flex-1 bg-gray-800 border-none rounded-lg p-3 focus:ring-2 focus:ring-blue-500"
            :disabled="form.processing" />
        <button type="button" :disabled="form.processing"
            class="bg-blue-600 px-6 py-2 rounded-lg font-bold disabled:opacity-50">
            {{ form.processing ? '...' : 'Kirim' }}
        </button>
    </form>
</template>
