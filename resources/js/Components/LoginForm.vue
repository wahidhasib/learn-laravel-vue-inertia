<template>
    <Form @submit.prevent="loginFunc">
        <div class="form-group mt-2">
            <label for="">Email</label>
            <input type="text" class="form-control" placeholder="Email..." v-model="form.email">
            <div class="mt-1 text-danger" v-if="form.errors.email">{{ form.errors.email }}</div>
        </div>
        <div class="form-group mt-2">
            <label for="">Password</label>
            <input type="password" class="form-control" placeholder="Password..." v-model="form.password">
            <div class="mt-1 text-danger" v-if="form.errors.password">{{ form.errors.password }}</div>
        </div>
        <div class="form-group mt-2">
            <button type="submit" class="btn btn-primary">Login</button>
            <p class="mt-2">Don't have an account? <Link :href="route('register')">Register</Link></p>
        </div>
    </Form>
</template>

<script setup>
import { Form, Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const form = useForm({
    email: null,
    password: null
})

const loginFunc = () => {
    form.post(route('login'))
}
</script>