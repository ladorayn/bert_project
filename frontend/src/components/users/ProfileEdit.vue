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
              <select name='wagroup' v-model="modelWagroup">
                <option value="">Select an option</option>
                <option v-for="item in wagroup" :value="item.name" :key="item">{{ item.name }}</option>
              </select>
            </div>

            <div class="overlay-container">
              <label>Email</label>
              <input type="text" name='name' v-model="forms.email" />
            </div>

            <div class="overlay-container">
              <label>Ubah Kata Sandi</label>
              <input type="password" name='name' v-model="modelPassword" />
            </div>

            <div class="overlay-container">
              <label>Community</label>
              <select disabled name='community' v-model="modelCommunity">
                <option value="">Select an option</option>
                <option v-for="item in community" :value="item.id" :key="item">{{ item.community }}</option>
              </select>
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

        </div>
        <navbar-component page="profile" />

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
      community: [],
      modelCommunity: 0,
      wagroup: [],
      modelWagroup: "",
      modelPassword: null
    };
  },
  watch: {},
  methods: {
    
    resultError(data) {
            var count = Object.keys(data).length;
            for (var x = 0; x < count; x++) {
                var nameOb = Object.keys(data)[x];
                var objectData = data[nameOb];
                for (var y = 0; y < objectData.length; y++) {
                    this.error(objectData[y]);
                }
            }
        },
    submitData() {
      this.isLoading = true
      let formData = new FormData();
      formData.append("name", this.forms.name);
      formData.append("phone", this.forms.phone);
      formData.append("address", this.forms.address);
      formData.append("email", this.forms.email);
      formData.append("password", this.modelPassword);
      formData.append("wa_group", this.modelWagroup);
      formData.append("community_id", this.modelCommunity);
      formData.append("image", this.file);

      const baseURI = this.$settings.endPoint + "pengguna/update/" + this.forms.user_id;
      this.$http
        .post(baseURI, formData, { timeout: 10000 })
        .then((response) => {
          this.isLoading = false
          if (response.data.status === 200) {
            //this.resetForm();
            this.errors = [];
            //console.log(response.data.datas.user_id);
            // var params = this.$onRandom(response.data.datas.id);
            // window.location.href = "/article/detail/" + params + "?status=200&msg=Successfully";
            this.success('Berhasil');
          } else {
            this.errors = response.data.errors;
            this.resultError(response.data.errors);
          }
        }).catch(error => {
          this.isLoading = false;
          if (error.code == "ECONNABORTED") {
            this.error("Please Check Your Internet Connection");
          } else {

            if (error.response) {
              if (error.response.status === 422) {
                this.errors = error.response.data.errors;
                this.resultError(error.response.data.errors);
              } else if (error.response.status === 500) {
                this.error(error.response.data.errors.message);
              } else {
                this.$router.push("/page-not-found");
              }
            }

          }


        });
    },
    loadCommunity() {
      const baseURI = this.$settings.endPoint + "get-community";
      this.isLoading = true;
      return this.$http
        .get(
          baseURI,
          {
            timeout: 10000,
            'headers': {
              'AppToken': this.$settings.jwtSecret,
            }
          }
        )
        .then((response) => {
          this.isLoading = false;
          console.log(response)
          this.community = response.data.datas;
          this.modelCommunity = this.detailUser.community_id;
        }).catch(error => {

          console.log('Error:', error);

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
    loadWagroup() {
      const baseURI = this.$settings.endPoint + "master-wa-group/get-wa-group";
      this.isLoading = true;
      return this.$http
        .get(
          baseURI,
          {
            timeout: 10000,
            'headers': {
              'AppToken': this.$settings.jwtSecret,
            }
          }
        )
        .then((response) => {
          this.isLoading = false;
          this.wagroup = response.data.datas;
          this.modelWagroup = this.detailUser.wa_group;
        }).catch(error => {

          console.log('Error:', error);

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
    previousPage() {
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
      this.forms.user_id = userDatas.sub.user_id;
      this.forms.name = userDatas.sub.name;
      this.forms.phone = userDatas.sub.phone;
      this.forms.email = userDatas.sub.email;
      this.forms.address = userDatas.sub.address;
      this.forms.wa_group = userDatas.sub.wa_group;

      this.imageUrl = userDatas.sub.image?userDatas.sub.image:this.imageUrl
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
    this.loadCommunity();
    this.loadWagroup();
  },
};
</script>
<style scoped>
@import '../_partials/partial.css';
</style>