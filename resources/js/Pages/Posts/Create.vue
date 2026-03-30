<template>
    <div class="container">
        <div class="row my-5">
            <div class="col-md-6 mx-auto my-2">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="card-title text-center mt-2">Add new Post</h5>
                    </div>
                    <div class="card-body">
                        <ContactForm/>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import ContactForm from '../../Components/ContactForm.vue';
</script>