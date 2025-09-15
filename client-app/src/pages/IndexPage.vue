<template>
  <q-page class="row items-center justify-evenly">
    <div class="col-6">
      <q-img :src="logo" />
    </div>
  </q-page>
</template>

<script setup lang="ts">
import logo from '../assets/splash3.png';
defineOptions({
  name: 'IndexPage',
});
</script>
