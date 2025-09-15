<script setup lang="ts">
import { ref } from 'vue';

const props = defineProps({
  title: String,
  styleOptions: Object,
});

const dialogStatus = ref(false);

const toggleDialogStatus = (status = true): void => {
  dialogStatus.value = status;
};

defineOptions({
  name: 'SettingsCustomDialog',
});
defineExpose({
  toggleDialogStatus,
});
</script>
<template>
  <q-dialog
    transition-show="jump-down"
    transition-hide="jump-up"
    backdrop-filter="blur(4px)"
    v-model="dialogStatus"
  >
    <q-card :style="props.styleOptions">
      <q-bar>
        <div class="text-h6">{{ props.title }}</div>

        <q-space />

        <q-btn dense flat icon="close" v-close-popup />
      </q-bar>

      <q-card-section
        :style="{height: Number((props.styleOptions as any).height.substring(0,(props.styleOptions as any).height.indexOf('p'))) - 90 +'px' }"
        class="scroll"
      >
        <slot name="body" />
      </q-card-section>

      <q-separator />

      <q-card-actions class="bg-grey-2">
        <slot name="footer" />
      </q-card-actions>
    </q-card>
  </q-dialog>
</template>
