<template>
  <div>
    <div v-if="isLoading">
      <!--begin::Loading Content-->
      <div class="main-wrapper">
        <div class="page-wrapper full-page">
          <div class="container">
            <div class="row">
              <!--begin::Card-->
              <div class="text-center mb-3 mt-4 overlay overlay-block" style="background-color: none">
                <div class="overlay-layer card-rounded bg-opacity-5">
                  <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                  </div>
                </div>
              </div>
              <!--end::Card-->
            </div>
          </div>
        </div>
      </div>
      <!--end::Loading Content-->
    </div>
    <div v-else>
      <div class="App">

        <div class="navbar-body">
          <div class="section-calendar">
            <p>All Events</p>
            <div v-for="(item, index) in rows" :key="index">
              <div class="community"><b>{{ item.community }}</b></div>
              <div class="divider" />
              <div class="item">                
                <div class="date">
                  <b>{{ formattedDate(item.start_date) }}</b><br />
                  {{ formattedMonth(item.start_date) }}
                </div>
                <div class="event">
                  <div><b>{{ item.type.type }}</b></div>
                  {{ item.name }}
                </div>
              </div>
              <!--div v-if="index < (rows.length - 1)" class="divider" /-->
            </div>
          </div>
        </div>

        <navbar-component page="event" />

      </div>

    </div>


  </div>
</template>


<script>
import navbarComponent from "@/components/_partials/navbars";

export default {
  name: "EventUser",
  components: {
    "navbar-component": navbarComponent,
  },
  data() {
    return {
      code: "",
      locale: "",
      maxToasts: 100,
      position: "up right",
      closeBtn: true,
      isLoading: false,
      detailUser: [],
      rows: [],
    };
  },
  watch: {},
  methods: {
    formattedDate(inputDate) {
      const dateObj = new Date(inputDate);
      const day = dateObj.getDate();
      const formattedDay = day < 10 ? `0${day}` : day.toString();
      return formattedDay;
    },
    formattedMonth(inputDate) {
      const dateObj = new Date(inputDate);
      // const month = dateObj.getMonth() + 1; 
      const monthAbbreviation = new Intl.DateTimeFormat('en', { month: 'short' }).format(dateObj);
      return monthAbbreviation;
    },
    loadItems() {
      const baseURI = this.$settings.endPoint + "master-event";

      //var columnFilters = this.serverParams.columnFilters;
      this.isLoading = true;
      return this.$http
        .get(
          baseURI +
          `?limit=10&page=1&sort_field=&sort_type=&source=user`,
          { timeout: 10000 }
        )
        .then((response) => {
          this.isLoading = false;
          this.rows = response.data.datas.data;

        }).catch(error => {

          if (error.code == "ECONNABORTED") {
            this.error(this.$t("check_internet_connection_txt"));

          } else {

            if (error.response) {
              if (error.response.status === 422) {
                this.errors = error.response.data.errors;
                this.resultError(error.response.data.errors);
              } else if (error.response.status === 500) {
                this.$router.push('/server-error');
              } else if (error.response.status === 401) {
                this.$router.push("/authorized-error");
              } else {
                this.$router.push('/page-not-found');
              }
            }

          }
        });
    },
    fetchIt() {
      const userDatas = this.$getUserInfo();
      this.detailUser = userDatas.sub;
      // let rolePermision = [];
      // userDatas.sub.permision_role.forEach(function(permision){
      //   if(permision.permission.controller == 'EventController'){
      //     rolePermision = permision;
      //   }
      // });

      // if(!rolePermision.method_read){
      //   this.$router.push("/authorized-error");
      // }
      // this.permision_role = rolePermision;


    },
    handleChange(code) {
      this.code = code;
    },
    refreshCaptchaCode() {
      this.$refs.captcha.refreshCaptcha();
    },
    makeOffer() {

    },

    success(kata) {
      const Toast = this.$swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener("mouseenter", this.$swal.stopTimer);
          toast.addEventListener("mouseleave", this.$swal.resumeTimer);
        },
      });
      Toast.fire({
        icon: "success",
        title: kata,
      });
    },

    error(kata) {
      const Toast = this.$swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener("mouseenter", this.$swal.stopTimer);
          toast.addEventListener("mouseleave", this.$swal.resumeTimer);
        },
      });
      Toast.fire({
        icon: "error",
        title: kata,
      });
    },

    fade(sType) {
      this.isLoading = sType;
    },

    loading() {
      this.fade(true);
      setTimeout(() => {
        this.fade(false);
      }, 1000); // hide the message after 3 seconds
    },
  },
  events: {},
  created: function () { },
  mounted() {
    this.loading();
    this.fetchIt();
    this.loadItems();
  },
};
</script>
<style scoped>
@import '../_partials/partial.css';
</style>