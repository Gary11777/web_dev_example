<template>
    <div class="counter-widget bg-white p-6 rounded-lg shadow-lg">
        <h3 class="text-xl font-semibold mb-4">Interactive Counter</h3>
        <div class="flex items-center justify-center space-x-4 mb-4">
            <button
                @click="decrement"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
            >
                -
            </button>
            <span class="text-3xl font-bold">{{ count }}</span>
            <button
                @click="increment"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors"
            >
                +
            </button>
        </div>
        <p class="text-sm text-gray-600 text-center">This is a Vue.js component example</p>
    </div>
</template>

<script>
import { ref } from 'vue';

export default {
    name: 'CounterWidget',
    setup() {
        const count = ref(0);

        const increment = () => {
            count.value++;
        };

        const decrement = () => {
            count.value--;
        };

        return {
            count,
            increment,
            decrement,
        };
    },
};
</script>

