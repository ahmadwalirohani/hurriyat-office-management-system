<script setup lang="ts">
import { AxiosError, AxiosResponse } from 'axios';
import { api } from 'src/boot/axios';
import ValidateForm from 'src/plugins/Validator';
import { onBeforeMount, reactive, Ref, ref, watch } from 'vue';
import product from '../assets/product.png';
import jMoment from 'moment-jalaali';
import { useQuasar } from 'quasar';

const items: Ref<Array<any>> = ref([]);
const itemReceives: Ref<Array<any>> = ref([]);
const itemDedications: Ref<Array<any>> = ref([]);
const itemIssues: Ref<Array<any>> = ref([]);
const $q = useQuasar();

let rawSuppliers: Array<any> = [];

const suppliers: Ref<Array<any>> = ref([]);

const reportModel = reactive({
  filter: null,
  selectedItem: [],
});

const receiveModel = reactive({
  quantity: null,
  price: null,
  remarks: null,
  loading: false,
  is_update: false,
  id: null,
  Validation: {
    quantity: false,
    price: false,
  },
  clearForm: function () {
    this.quantity = null;
    this.price = null;
    this.remarks = null;
    this.loading = false;
    this.is_update = false;
    this.id = null;
  },
});

const dedicationModel = reactive({
  quantity: null,
  employee: null,
  remarks: null,
  loading: false,
  is_update: false,
  id: null,
  Validation: {
    quantity: false,
    employee: false,
  },
  clearForm: function () {
    this.quantity = null;
    this.employee = null;
    this.remarks = null;
    this.loading = false;
    this.is_update = false;
    this.id = null;
  },
});

const issueModel = reactive({
  quantity: null,
  remarks: null,
  loading: false,
  is_update: false,
  id: null,
  Validation: {
    quantity: false,
  },
  clearForm: function () {
    this.quantity = null;
    this.remarks = null;
    this.loading = false;
    this.is_update = false;
    this.id = null;
  },
});

const imageUploaderRef = ref();
const itemTabs: Ref<string> = ref('info');

const onFormSubmit = (): void => {
  const vdForm = new ValidateForm(formDataModel, {
    name: ['required', ''],
    code: ['required', ''],
    model: ['required', ''],
    type: ['required', ''],
  });

  if (vdForm.validate().is_form_valid) {
    formDataModel.loading = true;

    api
      .postForm('/items', formDataModel)
      .then((Response: AxiosResponse<Array<any>>): void => {
        $q.notify({
          message: 'عملیه په بریا سره ترسره سول',
          color: 'green',
        });

        items.value = Response.data;

        formDataModel.clearForm();
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (formDataModel.loading = false));
  }
};

const onReceiveSubmit = (): void => {
  const vdForm = new ValidateForm(receiveModel, {
    quantity: ['required', ''],
    price: ['required', ''],
  });

  if (vdForm.validate().is_form_valid) {
    receiveModel.loading = true;

    api
      .post('/items_receive', {
        ...receiveModel,
        item_id: (reportModel.selectedItem[0] as any)?.id,
      })
      .then((Response: AxiosResponse<Array<any>>): void => {
        $q.notify({
          message: 'عملیه په بریا سره ترسره سول',
          color: 'green',
        });

        itemReceives.value = Response.data;

        api.get('/items').then((Response: AxiosResponse<Array<any>>) => {
          items.value = Response.data;
        });

        receiveModel.clearForm();
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (receiveModel.loading = false));
  }
};

const onDedicationSubmit = (): void => {
  const vdForm = new ValidateForm(dedicationModel, {
    quantity: ['required', ''],
    employee: ['required', ''],
  });

  if (vdForm.validate().is_form_valid) {
    dedicationModel.loading = true;

    api
      .post('/items_dedication', {
        ...dedicationModel,
        item_id: (reportModel.selectedItem[0] as any)?.id,
      })
      .then((Response: AxiosResponse<Array<any>>): void => {
        $q.notify({
          message: 'عملیه په بریا سره ترسره سول',
          color: 'green',
        });

        itemDedications.value = Response.data;

        dedicationModel.clearForm();
        api.get('/items').then((Response: AxiosResponse<Array<any>>) => {
          items.value = Response.data;
        });
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (dedicationModel.loading = false));
  }
};

const onIssueSubmit = (): void => {
  const vdForm = new ValidateForm(issueModel, {
    quantity: ['required', ''],
    employee: ['required', ''],
  });

  if (vdForm.validate().is_form_valid) {
    issueModel.loading = true;

    api
      .post('/items_issue', {
        ...issueModel,
        item_id: (reportModel.selectedItem[0] as any)?.id,
      })
      .then((Response: AxiosResponse<Array<any>>): void => {
        $q.notify({
          message: 'عملیه په بریا سره ترسره سول',
          color: 'green',
        });

        itemIssues.value = Response.data;

        issueModel.clearForm();
        api.get('/items').then((Response: AxiosResponse<Array<any>>) => {
          items.value = Response.data;
        });
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (issueModel.loading = false));
  }
};

const formDataModel = reactive({
  name: null,
  code: null,
  type: null,
  department: null,
  model: null,
  is_update: false,
  status: true,
  image: null,
  current_stock: null,
  opening_stock: null,
  reserve_stock: null,
  price: null,
  remarks: null,
  id: null,
  is_first_stock: false,
  loading: false,
  Validation: {
    name: false,
    code: false,
    model: false,
    type: false,
  },
  clearForm: function () {
    this.name = null;
    this.code = null;
    this.type = null;
    this.department = null;
    this.model = null;
    this.is_first_stock = false;
    this.is_update = false;
    this.status = true;
    this.image = null;
    previewImage.value = product;
    this.current_stock = null;
    this.opening_stock = null;
    this.reserve_stock = null;
    this.price = null;
    this.remarks = null;
    this.id = null;
  },
});

const previewImage: Ref<string> = ref(product);

const uploadImage = (v: any) => {
  if (true) {
    let reader = new FileReader();
    reader.onload = function () {
      previewImage.value = (event as any).target.result;
    };
    reader.readAsDataURL(v);
  }
};

const showUploader = () => {
  imageUploaderRef.value.pickFiles();
};

const deleteItem = (row: any) => {
  var confirm = window.confirm('Are sure to delete item');
  if (confirm) {
    row.loading = true;
    api
      .delete(`/items/${row.id}`)
      .then((Response: AxiosResponse<Array<any>>) => {
        $q.notify({
          message: 'عملیه په بریا سره ترسره سول',
          color: 'green',
        });

        items.value = Response.data;
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (row.loading = false));
  }
};

const deleteReceiveItem = (row: any) => {
  var confirm = window.confirm('Are sure to delete item receive');
  if (confirm) {
    row.loading = true;
    api
      .delete(`/items_receive/${row.id}`)
      .then((Response: AxiosResponse<Array<any>>) => {
        $q.notify({
          message: 'عملیه په بریا سره ترسره سول',
          color: 'green',
        });

        itemReceives.value = Response.data;
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (row.loading = false));
  }
};

const deleteDedicateItem = (row: any) => {
  var confirm = window.confirm('Are sure to delete item dedicate');
  if (confirm) {
    row.loading = true;
    api
      .delete(`/items_dedication/${row.id}`)
      .then((Response: AxiosResponse<Array<any>>) => {
        $q.notify({
          message: 'عملیه په بریا سره ترسره سول',
          color: 'green',
        });

        itemDedications.value = Response.data;
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (row.loading = false));
  }
};

const deleteIssueItem = (row: any) => {
  var confirm = window.confirm('Are sure to delete item dedicate');
  if (confirm) {
    row.loading = true;
    api
      .delete(`/items_issue/${row.id}`)
      .then((Response: AxiosResponse<Array<any>>) => {
        $q.notify({
          message: 'عملیه په بریا سره ترسره سول',
          color: 'green',
        });

        itemIssues.value = Response.data;
      })
      .catch((Error: AxiosError<any>) => {
        $q.notify({
          message: Error.response?.data.message,
          color: 'red',
        });
      })
      .finally(() => (row.loading = false));
  }
};

const tableColumns = [
  { name: 'actions', label: '', field: 'actions' },
  {
    name: 'id',
    required: true,
    label: 'No.',
    align: 'left',
    field: (row: any) => row.id,
    format: (val: any) => `${val}`,
    sortable: true,
  },
  {
    name: 'name',
    align: 'center',
    label: 'نوم',
    field: 'name',
    sortable: true,
  },
  { name: 'code', label: 'کود', field: 'code', sortable: true },
  { name: 'type', label: 'ډول', field: 'type', sortable: true },
  { name: 'model', label: 'ماډل', field: 'model', sortable: true },
  { name: 'department', label: 'څانګه', field: 'department', sortable: true },
  {
    name: 'current_stock',
    label: 'اوسنی موجودی',
    field: 'current_stock',
    sortable: true,
  },
  {
    name: 'opening_stock',
    label: 'زړه موجودی',
    field: 'opening_stock',
    sortable: true,
  },
  {
    name: 'reserve_stock',
    label: 'ریزرب موجودی',
    field: 'reserve_stock',
    sortable: true,
  },
  { name: 'price', label: 'نرخ', field: 'price', sortable: true },
  { name: 'remarks', label: 'توضیحات', field: 'remarks', sortable: true },
  {
    name: 'created_at',
    label: 'تاریخ',
    field: (row: any) =>
      jMoment(new Date(row.created_at)).format('jYYYY/jMM/jDD'),
    sortable: true,
  },
  {
    name: 'user',
    label: 'یوزر',
    field: (row: any) => row.user.name,
    sortable: true,
  },
  { name: 'status', label: 'حالت', field: 'status' },
];

onBeforeMount(async function () {
  api.get('/items/create').then((Response: any) => {
    formDataModel.code = `Item-${Response.data}` as any;
  });
  api.get('/items').then((Response: AxiosResponse<Array<any>>) => {
    items.value = Response.data;
  });

  api.get('/employee').then((Response: AxiosResponse<Array<any>>) => {
    rawSuppliers = Response.data.map((e) => ({
      value: e.id,
      label: e.name,
    }));
  });
});

watch(reportModel, function (nVal: any) {
  if (nVal.selectedItem.length) {
    api
      .get('/items_receive/' + nVal.selectedItem[0]?.id)
      .then((Response: AxiosResponse<Array<any>>) => {
        itemReceives.value = Response.data;
      });
    api
      .get('/items_dedication/' + nVal.selectedItem[0]?.id)
      .then((Response: AxiosResponse<Array<any>>) => {
        itemDedications.value = Response.data;
      });

    api
      .get('/items_issue/' + nVal.selectedItem[0]?.id)
      .then((Response: AxiosResponse<Array<any>>) => {
        itemIssues.value = Response.data;
      });
  } else {
    itemDedications.value = [];
    itemReceives.value = [];
    itemIssues.value = [];
  }
});

function filterFn(val: any, update: any) {
  update(() => {
    const needle = val.toLowerCase();
    suppliers.value = rawSuppliers.filter(
      (v) => v.label.toLowerCase().indexOf(needle) > -1
    );
  });
}
</script>
<template>
  <div class="row q-col-gutter-y-md q-col-gutter-x-md q-mt-sm">
    <div class="col-4">
      <q-card style="height: 84dvh">
        <q-card-section>
          <div class="text-h6 q-mb-md">نوی جنس</div>

          <q-tabs
            v-model="itemTabs"
            align="justify"
            dense
            :class="$q.dark.isActive ? 'bg-grey-9' : 'bg-grey-3'"
          >
            <q-tab name="info" icon="playlist_add" label="جنس ثبت" />
            <q-tab name="units" icon="add_home" label="جنس اضافه " />
            <q-tab name="dedication" icon="add_link" label="جنس قید " />
            <q-tab name="issue" icon="playlist_remove" label="جنس ضایع " />
          </q-tabs>

          <q-tab-panels v-model="itemTabs" animated>
            <q-tab-panel name="info" class="bg-lime-1 text-dark">
              <div class="row q-col-gutter-y-md q-col-gutter-x-md">
                <div class="col-md-12">
                  <div
                    style="
                      height: 120px;
                      border: 2px dashed;
                      width: 120px;
                      margin: auto;
                    "
                  >
                    <q-img :src="previewImage || product" />

                    <q-file
                      filled
                      dense
                      square
                      color="dark"
                      name="image"
                      style="display: none"
                      stacked
                      @update:model-value="uploadImage"
                      accept="image/*"
                      ref="imageUploaderRef"
                      label="جنس عکس  "
                      v-model="formDataModel.image"
                    />
                  </div>
                  <center>
                    <q-btn
                      label="عکس انتخاب"
                      push
                      color="primary"
                      dense
                      size="sm"
                      style="width: 150px"
                      class="q-mt-sm"
                      @click="showUploader"
                    />
                  </center>
                </div>
                <div class="col-6">
                  <q-input
                    v-model="formDataModel.name"
                    :error="formDataModel.Validation.name"
                    filled
                    label="جنس نوم *"
                    dense
                    hide-bottom-space
                  />
                </div>
                <div class="col-6">
                  <q-input
                    v-model="formDataModel.type"
                    filled
                    :error="formDataModel.Validation.type"
                    label="جنس ډول *"
                    dense
                    hide-bottom-space
                  />
                </div>
                <div class="col-6">
                  <q-input
                    v-model="formDataModel.code"
                    :error="formDataModel.Validation.code"
                    filled
                    label="جنس کود *"
                    dense
                    readonly
                    hide-bottom-space
                  />
                </div>
                <div class="col-6">
                  <q-input
                    v-model="formDataModel.model"
                    :error="formDataModel.Validation.model"
                    filled
                    label="جنس موډل *"
                    dense
                    hide-bottom-space
                  />
                </div>
                <div class="col-6">
                  <q-input
                    v-model="formDataModel.department"
                    filled
                    label=" ډیپارټمینټ"
                    dense
                    hide-bottom-space
                  />
                </div>
                <div class="col-6">
                  <q-input
                    v-model="formDataModel.price"
                    filled
                    label=" نرخ"
                    mask="##.##"
                    fill-mask="0"
                    reverse-fill-mask
                    dense
                    hide-bottom-space
                  />
                </div>
                <div class="col-4">
                  <q-input
                    v-model="formDataModel.current_stock"
                    filled
                    label=" اوسنی موجودی"
                    dense
                    type="number"
                    hide-bottom-space
                  />
                </div>
                <div class="col-4">
                  <q-input
                    v-model="formDataModel.opening_stock"
                    filled
                    label=" زړه موجودی"
                    dense
                    type="number"
                    hide-bottom-space
                  />
                </div>
                <div class="col-4">
                  <q-input
                    v-model="formDataModel.reserve_stock"
                    filled
                    label=" ریزرب موجودی"
                    dense
                    type="number"
                    hide-bottom-space
                  />
                </div>
                <div class="col-12">
                  <q-input
                    v-model="formDataModel.remarks"
                    filled
                    label="  توضیحات"
                    dense
                    rows="2"
                    type="textarea"
                    hide-bottom-space
                  />
                </div>

                <div class="col-12">
                  <q-btn-toggle
                    spread
                    v-model="formDataModel.status"
                    :options="[
                      {
                        label: 'فعال',
                        value: true,
                      },
                      {
                        label: 'غیر فعال',
                        value: false,
                      },
                    ]"
                  />
                </div>
                <div class="q-mt-sm">
                  <q-checkbox
                    v-model="formDataModel.is_first_stock"
                    label="ایا لومړنی جنس دی "
                  />
                  <q-btn
                    icon="save"
                    label="ثبت"
                    push
                    type="submit"
                    class="q-ml-md q-mr-md"
                    color="primary"
                    @click="onFormSubmit"
                    :loading="formDataModel.loading"
                  />
                  <q-btn icon="refresh" label="پاکول" push />
                </div>
              </div>
            </q-tab-panel>

            <q-tab-panel
              style="height: 60dvh"
              name="units"
              class="bg-lime-1 text-dark"
            >
              <div class="row q-col-gutter-y-md q-col-gutter-x-md">
                <div class="col-6">
                  <q-input
                    v-model="receiveModel.quantity"
                    :error="receiveModel.Validation.quantity"
                    filled
                    label=" تعداد *"
                    dense
                    type="number"
                    hide-bottom-space
                  />
                </div>
                <div class="col-6">
                  <q-input
                    v-model="receiveModel.price"
                    :error="receiveModel.Validation.price"
                    filled
                    label=" نرخ *"
                    dense
                    type="number"
                    hide-bottom-space
                  />
                </div>
                <div class="col-8">
                  <q-input
                    v-model="receiveModel.remarks"
                    filled
                    label=" توضیحات "
                    dense
                    hide-bottom-space
                  />
                </div>
                <div class="col-4">
                  <q-btn
                    label="ثبت"
                    icon="save"
                    @click="onReceiveSubmit"
                    :disable="reportModel.selectedItem.length <= 0"
                    :loading="receiveModel.loading"
                    class="full-width"
                  />
                </div>
                <div class="col-12" style="height: 45dvh; overflow: auto">
                  <q-markup-table dense separator="cell" flat bordered>
                    <thead>
                      <tr>
                        <th class="text-left"></th>
                        <th class="text-left">No.</th>
                        <th>تعداد</th>
                        <th>نرخ</th>
                        <th>تفصیل</th>
                        <th>تاریخ</th>
                        <th>یوزر</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(item, i) in itemReceives" :key="i">
                        <td>
                          <q-btn-group flat class="q-mr-md">
                            <q-btn
                              dense
                              icon="edit"
                              @click="
                                () => {
                                  receiveModel.id = item.id;
                                  receiveModel.quantity = item.quantity;
                                  receiveModel.price = item.price;
                                  receiveModel.remarks = item.remarks;
                                  receiveModel.is_update = true;
                                }
                              "
                            />
                            <q-btn
                              dense
                              :loading="item.loading"
                              icon="delete"
                              @click="deleteReceiveItem(item)"
                            />
                          </q-btn-group>
                        </td>
                        <td>{{ i + 1 }}</td>
                        <td>{{ item.quantity }}</td>
                        <td>{{ item.price }}</td>
                        <td>{{ item.remarks }}</td>
                        <td>
                          {{
                            jMoment(new Date(item.created_at)).format(
                              'jYYYY/jMM/jDD'
                            )
                          }}
                        </td>
                        <td>{{ item.user.name }}</td>
                      </tr>
                      <tr v-if="itemReceives.length == 0">
                        <td colspan="7">معلومات پیدا نه سول</td>
                      </tr>
                    </tbody>
                  </q-markup-table>
                </div>
              </div>
            </q-tab-panel>

            <q-tab-panel
              style="height: 60dvh"
              name="dedication"
              class="bg-lime-1 text-dark"
            >
              <div class="row q-col-gutter-y-md q-col-gutter-x-md">
                <div class="col-6">
                  <q-select
                    v-model="dedicationModel.employee"
                    :error="dedicationModel.Validation.employee"
                    filled
                    label=" کارمند *"
                    dense
                    use-input
                    input-debounce="0"
                    :options="suppliers"
                    options-dense
                    @filter="filterFn"
                    hide-bottom-space
                  />
                </div>
                <div class="col-6">
                  <q-input
                    v-model="dedicationModel.quantity"
                    :error="dedicationModel.Validation.quantity"
                    filled
                    label=" تعداد *"
                    dense
                    type="number"
                    hide-bottom-space
                  />
                </div>

                <div class="col-8">
                  <q-input
                    v-model="dedicationModel.remarks"
                    filled
                    label=" توضیحات "
                    dense
                    hide-bottom-space
                  />
                </div>
                <div class="col-4">
                  <q-btn
                    label="ثبت"
                    icon="save"
                    @click="onDedicationSubmit"
                    :disable="reportModel.selectedItem.length <= 0"
                    :loading="dedicationModel.loading"
                    class="full-width"
                  />
                </div>
                <div class="col-12" style="height: 45dvh; overflow: auto">
                  <q-markup-table dense separator="cell" flat bordered>
                    <thead>
                      <tr>
                        <th class="text-left"></th>
                        <th class="text-left">No.</th>
                        <th>کارمند</th>
                        <th>تعداد</th>
                        <th>تفصیل</th>
                        <th>تاریخ</th>
                        <th>یوزر</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(item, i) in itemDedications" :key="i">
                        <td>
                          <q-btn-group flat class="q-mr-md">
                            <q-btn
                              dense
                              icon="edit"
                              @click="
                                () => {
                                  dedicationModel.id = item.id;
                                  dedicationModel.quantity = item.quantity;
                                  dedicationModel.employee =
                                    rawSuppliers.filter(
                                      (e) => e.value == item.employee_id
                                    )[0];
                                  dedicationModel.remarks = item.remarks;
                                  dedicationModel.is_update = true;
                                }
                              "
                            />
                            <q-btn
                              dense
                              :loading="item.loading"
                              icon="delete"
                              @click="deleteDedicateItem(item)"
                            />
                          </q-btn-group>
                        </td>
                        <td>{{ i + 1 }}</td>
                        <td>{{ item.employee.name }}</td>
                        <td>{{ item.quantity }}</td>
                        <td>{{ item.remarks }}</td>
                        <td>
                          {{
                            jMoment(new Date(item.created_at)).format(
                              'jYYYY/jMM/jDD'
                            )
                          }}
                        </td>
                        <td>{{ item.user.name }}</td>
                      </tr>
                      <tr v-if="itemDedications.length == 0">
                        <td colspan="7">معلومات پیدا نه سول</td>
                      </tr>
                    </tbody>
                  </q-markup-table>
                </div>
              </div>
            </q-tab-panel>

            <q-tab-panel
              style="height: 60dvh"
              name="issue"
              class="bg-lime-1 text-dark"
            >
              <div class="row q-col-gutter-y-md q-col-gutter-x-md">
                <div class="col-6">
                  <q-input
                    v-model="issueModel.quantity"
                    :error="issueModel.Validation.quantity"
                    filled
                    label=" تعداد *"
                    dense
                    type="number"
                    hide-bottom-space
                  />
                </div>

                <div class="col-8">
                  <q-input
                    v-model="issueModel.remarks"
                    filled
                    label=" توضیحات "
                    dense
                    hide-bottom-space
                  />
                </div>
                <div class="col-4">
                  <q-btn
                    label="ثبت"
                    icon="save"
                    @click="onIssueSubmit"
                    :disable="reportModel.selectedItem.length <= 0"
                    :loading="issueModel.loading"
                    class="full-width"
                  />
                </div>
                <div class="col-12" style="height: 45dvh; overflow: auto">
                  <q-markup-table dense separator="cell" flat bordered>
                    <thead>
                      <tr>
                        <th class="text-left"></th>
                        <th class="text-left">No.</th>
                        <th>تعداد</th>
                        <th>تفصیل</th>
                        <th>تاریخ</th>
                        <th>یوزر</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(item, i) in itemIssues" :key="i">
                        <td>
                          <q-btn-group flat class="q-mr-md">
                            <q-btn
                              dense
                              icon="edit"
                              @click="
                                () => {
                                  issueModel.id = item.id;
                                  issueModel.quantity = item.quantity;
                                  issueModel.remarks = item.remarks;
                                  issueModel.is_update = true;
                                }
                              "
                            />
                            <q-btn
                              dense
                              :loading="item.loading"
                              icon="delete"
                              @click="deleteIssueItem(item)"
                            />
                          </q-btn-group>
                        </td>
                        <td>{{ i + 1 }}</td>
                        <td>{{ item.quantity }}</td>
                        <td>{{ item.remarks }}</td>
                        <td>
                          {{
                            jMoment(new Date(item.created_at)).format(
                              'jYYYY/jMM/jDD'
                            )
                          }}
                        </td>
                        <td>{{ item.user.name }}</td>
                      </tr>
                      <tr v-if="itemIssues.length == 0">
                        <td colspan="7">معلومات پیدا نه سول</td>
                      </tr>
                    </tbody>
                  </q-markup-table>
                </div>
              </div>
            </q-tab-panel>
          </q-tab-panels>
        </q-card-section>
      </q-card>
    </div>
    <div class="col-8">
      <q-card style="height: 84dvh">
        <q-card-section>
          <div style="height: 80dvh">
            <q-table
              :rows="items"
              row-key="id"
              :columns="(tableColumns as any)"
              flat
              dense
              bordered
              separator="cell"
              :filter="reportModel.filter"
              class="sticky-table"
              v-model:selected="reportModel.selectedItem"
              selection="single"
            >
              <template #top>
                <div class="text-h6">ټول اجناس</div>
                <q-space />
                <q-input
                  flat
                  dense
                  label="پلټنه "
                  v-model="reportModel.filter"
                />
              </template>

              <template #body-cell-status="{ row }">
                <q-td>
                  <q-badge
                    :label="row.status == 1 ? 'فعال' : 'غیر فعال'"
                    :color="row.status == 1 ? 'green' : 'red'"
                    class="text-subtitle2"
                  />
                </q-td>
              </template>
              <template #body-cell-actions="{ row }">
                <q-td>
                  <q-btn-group flat class="q-mr-md">
                    <q-btn
                      dense
                      icon="edit"
                      @click="
                        () => {
                          formDataModel.id = row.id;
                          formDataModel.name = row.name;
                          formDataModel.code = row.code;
                          formDataModel.current_stock = row.current_stock;
                          formDataModel.opening_stock = row.opening_stock;
                          formDataModel.reserve_stock = row.reserve_stock;
                          formDataModel.price = row.price;
                          formDataModel.department = row.department;
                          formDataModel.type = row.type;
                          formDataModel.model = row.model;
                          formDataModel.is_update = true;
                          formDataModel.is_first_stock = row.is_first_stock
                            ? true
                            : false;
                          formDataModel.remarks = row.remarks;
                          formDataModel.status = row.status ? true : false;
                          previewImage = row.image;
                        }
                      "
                    />
                    <q-btn
                      dense
                      :loading="row.loading"
                      icon="delete"
                      @click="deleteItem(row)"
                    />
                  </q-btn-group>
                  <q-avatar square>
                    <q-img :src="row.image || product" />
                  </q-avatar>
                </q-td>
              </template>
            </q-table>
          </div>
        </q-card-section>
      </q-card>
    </div>
  </div>
</template>
