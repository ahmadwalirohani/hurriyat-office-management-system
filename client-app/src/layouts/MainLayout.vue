<template>
  <q-layout class="bg-grey-1" view="hHh Lpr fFf">
    <q-header
      elevated
      class="text-white"
      style="background: #24292e"
      height-hint="61.59"
    >
      <q-toolbar class="q-px-md">
        <q-avatar
          size="50px"
          :style="$q.screen.gt.sm ? { marginRight: '140px' } : {}"
          rounded
          class="q-mr-sm"
        >
          <q-img src="../assets/splash3.png" />
        </q-avatar>

        <q-toolbar-title shrink class="text-weight-bold">
          Hurriyat Radio HR & Inventory System
        </q-toolbar-title>

        <q-space />
        <div
          v-if="$q.screen.gt.sm"
          class="GL__toolbar-link q-ml-xs q-gutter-md text-body2 text-weight-bold row items-center no-wrap"
        >
          <q-tabs v-model="pageTabs" inline-label narrow-indicator>
            <q-route-tab label="عمومي صفحه" icon="home" to="/" exact />
            <q-route-tab
              label="کارمند ثبت"
              icon="person_add_alt_1"
              to="/add-employee"
              :disable="user.role == 'stock_manager'"
              exact
            />
            <q-route-tab
              label="کارمند لیست"
              icon="person_search"
              :disable="user.role == 'stock_manager'"
              to="/list-employee"
              exact
            />
            <q-route-tab
              label=" د اجناسو تنظیم"
              icon="post_add"
              to="/item-inventory"
              exact
              :disable="user.role == 'hr_manager'"
            />
          </q-tabs>
        </div>

        <q-space />

        <div class="q-pl-sm q-gutter-sm row items-center no-wrap">
          <q-btn dense flat @click="logoutUser" round icon="logout" />
          <q-btn dense flat>
            <div class="row items-center no-wrap">
              <q-icon name="settings" />
            </div>
            <q-menu auto-close>
              <q-list dense style="min-width: 100px">
                <q-item
                  clickable
                  :disable="user.role != 'admin'"
                  class="GL__menu-link"
                  @click="
                    () => {
                      refOfUserDialog?.toggleDialogStatus(true);
                    }
                  "
                >
                  <q-item-section click>یوزران</q-item-section>
                </q-item>
              </q-list>
            </q-menu>
          </q-btn>
        </div>
        <UsersSetting ref="refOfUserDialog" />
      </q-toolbar>
    </q-header>

    <q-page-container>
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<script setup>
import { ref } from 'vue';
import UsersSetting from 'src/@components/settings/UsersSetting.vue';
import { LoadingBar } from 'quasar';
import { api } from 'src/boot/axios';
import { useRouter } from 'vue-router';

const pageTabs = ref('/');

const refOfUserDialog = ref(undefined);
const router = useRouter();
const user = JSON.parse(localStorage.getItem('userData'));
LoadingBar.setDefaults({
  size: '3px',
  color: 'blue',
  position: 'top',
  reverse: true,
});

const logoutUser = () => {
  api.get('/logout').then(() => {
    localStorage.removeItem('userData');
    localStorage.removeItem('accessToken');
    router.replace('/login');
  });
};
</script>

<style lang="sass">
.GL
  &__select-GL__menu-link
    .default-type
      visibility: hidden

    &:hover
      background: #0366d6
      color: white
      .q-item__section--side
        color: white
      .default-type
        visibility: visible

  &__toolbar-link
    a
      color: white
      text-decoration: none
      &:hover
        opacity: 0.7

  &__menu-link:hover
    background: #0366d6
    color: white

  &__menu-link-signed-in,
  &__menu-link-status
    &:hover
      & > div
        background: white !important

  &__menu-link-status
    color: $blue-grey-6
    &:hover
      color: $light-blue-9

  &__toolbar-select.q-field--focused
    width: 450px !important
    .q-field__append
      display: none
</style>
