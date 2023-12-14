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
        <div class="navbars-body">
          <form @submit.prevent="submitData" class="section-edit-profile">
            <div class="header">
              <img @click="previousPage" src="/assets/images/icon_back.png" alt="Back Icon" />
              <p>Edit Profil</p>
              <input type="image" src="/assets/images/icon_save.png" alt="Save" />
            </div>

            <img class="profile-picture" :src="imageUrl" alt="Profile" />

            <!-- <div class="picture-selector">
              <label htmlFor='image'><u>Ganti Foto</u></label>
              <!- <input type="file" id="image" name="image" accept="image/*" @change="previewImage" /> ->
              <input type="file" id="image" name="image" accept="image/*" ref="fileInput" @click="handleFileChange" />
              <button @click="uploadFile">Unggah File</button>
              <div v-if="file">File yang Dipilih: {{ file.name }}</div>

            </div> -->



            <div class="picture-selector">
              <label for="image"><u>Ganti Foto</u></label>
              <input type="file" id="image" name="image" accept="image/*" ref="fileInput" @change="handleFileChange" />
              <!-- <button @click="uploadFile">Unggah File</button>
                <div v-if="file">File yang Dipilih: {{ file.name }}</div> -->
            </div>



            <div class="overlay-container">
              <label>Nama</label>
              <input type="text" name='name' v-model="forms.name" />
            </div>

            <div class="overlay-container">
              <label>No. Handphone</label>
              <input type="tel" name='phone' v-model="forms.phone" />
            </div>

            <div class="overlay-container">
              <label>Alamat Lengkap</label>
              <textarea type="text" name='address' v-model="forms.address" />
            </div>

            <div class="overlay-container">
              <label>Asal Group Whatsapp</label>
              <select />
            </div>

            <div class="overlay-container">
              <label>Email</label>
              <input type="text" name='name' v-model="forms.email" />
            </div>
            
            <div class="overlay-container">
              <label>Ubah Kata Sandi</label>
              <input type="password" name='name' v-model="forms.password" />
            </div>

            <!-- { errorMessage && (<div class="error">{errorMessage}</div>) } -->

          </form>

          <!-- <div class="section-edit-private">
            <p>Akun</p>

            <Link to='/profile/edit/email'>
            <div class="overlay-container">
              <label>Alamat Email</label>
              <div class="box top" type="text" name='name'>
                <div>{user.email}</div>
                <img src={Arrow} alt="Arrow" />
              </div>
            </div>
            </Link>

            <Link to='/profile/edit/password'>
            <div class="overlay-container">
              <label>Kata Sandi</label>
              <div class="box bottom" type="text" name='name'>
                <div>********</div>
                <img src={Arrow} alt="Arrow" />
              </div>
            </div>
            </Link>
          </div> -->


          <navbar-component page="profile" />

        </div>

      </div>

    </div>
  </div>
</template>


<script>
import navbarComponent from "@/components/_partials/navbars";

export default {
  name: "ProfileUser",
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
      errors: [],
      forms: {
      },
      file: null,
      imageUrl: "/assets/images/maternity.png",
    };
  },
  watch: {},
  methods: {
    previousPage(){
      this.$router.go(-1);
      //window.history.back();
    },
    handleFileChange(event) {
      this.file = event.target.files[0];
      this.previewImage();
    },
    previewImage() {
      if (this.file) {
        const reader = new FileReader();

        reader.onload = (e) => {
          this.imageUrl = e.target.result;
        };

        reader.readAsDataURL(this.file);
      }
    },
    uploadFile() {
      // Lakukan proses unggah file di sini
      console.log("File berhasil diunggah:", this.file);

      // Reset file setelah diunggah jika diperlukan
      this.file = null;

      // Jika ingin mengakses file input secara programatik, dapat menggunakan ref
      this.$refs.fileInput.value = null;
    },
    fetchIt() {
      const userDatas = this.$getUserInfo();
      this.detailUser = userDatas.sub;
      this.forms.name = userDatas.sub.name;
      this.forms.phone = userDatas.sub.phone;
      this.forms.email = userDatas.sub.email;
      this.forms.address = userDatas.sub.address;
      this.forms.wa_group = userDatas.sub.wa_group;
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
  },
};
</script>
<style scoped>
@import '../_partials/partial.css';
</style>