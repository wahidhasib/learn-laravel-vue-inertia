<template>
    <Form @submit.prevent="loginFunc">
        <div class="form-group mt-2">
            <label for="">Name</label>
            <input type="text" class="form-control" :class="form.errors.name ? 'is-invalid' : ''" placeholder="Name..." v-model="form.name">
            <div class="mt-1 text-danger" v-if="form.errors.name">{{ form.errors.name }}</div>
        </div>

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
            <label for="">Password confirmation</label>
            <input type="password" class="form-control" placeholder="Password confirmation..." v-model="form.password_confirmation">
            <div class="mt-1 text-danger" v-if="form.errors.password_confirmation">{{ form.errors.password_confirmation }}</div>
        </div>

        <div class="form-group mt-2">
            <button type="submit" class="btn btn-primary">Register</button>
            <p class="mt-2">Already have an account? <Link :href="route('login')">Login</Link></p>
        </div>
    </Form>
</template>

<script setup>
import { Form, Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const form = useForm({
    name: null,
    email: null,
    password: null,
    password_confirmation: null
})

const loginFunc = () => {
    form.post(route('register'))
}
</script>