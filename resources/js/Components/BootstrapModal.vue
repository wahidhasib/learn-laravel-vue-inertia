<template>
    <!-- Modal -->
    <div class="modal fade" :id="target" tabindex="-1" :aria-labelledby="target + 'Label'" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header">
                    <slot name="header" />
                </div>

                <!-- Body -->
                <div class="modal-body">
                    <slot />
                </div>

                <!-- Footer -->
                <div class="modal-footer">
                    <slot name="footer" />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>


const props = defineProps({
    target: {
        type: String,
        required: true,
    }
})
</script>