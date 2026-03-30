<template>
    <div class="card bg-light my-5">
        <div class="card-header d-flex align-items-center justify-content-between bg-white">
            <Link :href="route('posts.create')" class="btn btn-primary">Create</Link>
            <Link v-if="page.props.auth.user" method="post" :href="route('logout')" class="btn btn-danger">Logout</Link>
            <Link v-else class="btn btn-success" :href="route('login')">Login</Link>
        </div>
        <div class="row my-3">
            <div class="col-md-6 mx-auto alert alert-success" v-if="page.flash.message">
                {{ page.flash.message }}
            </div>
        </div>
        <div v-if="posts.data.length > 0">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2 mx-auto">
                        <!-- Links for order Posts -->
                    </div>
                </div>
            </div>
            <div class="row">
                <PostItem :post="post" v-for="post in posts.data" :key="post.id"/>
            </div>
            <div class="card-footer bg-white d-flex align-items-center justify-content-center">
                <div class="mt-3">
                    <ul class="pagination">
                        <li v-for="(link, index) in posts.links"
                            :key="index"
                            :class="`page-item ${link.active ? 'active' : ''}`"
                        >
                            <Link :href="`${link.url}`"
                            class="page-link"
                            v-if="link.url !== null"
                            v-html="link.label"
                            ></Link>
                        </li>
                    </ul>
                    <p class="text-center text-muted">Showing {{ posts.from }}-{{ posts.to }} of {{ posts.total }}</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import Swal from 'sweetalert2';
import { watch } from 'vue';
import { route } from 'ziggy-js';
import PostItem from './PostItem.vue';

const props = defineProps({
    posts: {
        type: Object,
        required: true,
    }
})

const page = usePage();

watch(
    () => page.props.flash?.message,
    (message) => {
        if (message) {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: message,
                showConfirmButton: false,
                timer: 3000,
            })
        }
    }
)
</script>