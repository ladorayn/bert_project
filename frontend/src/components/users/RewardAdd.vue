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
                <div class="overlay-container">
                    <img class='header-add-reward' src="/assets/images/header_reward.png" alt='Header' />
                    <div class='section-add-reward'>
                        <div class='toolbar'>
                            <img src="/assets/images/arrow_white.png" alt='Arrow' @click="previousPage" />
                            <p>Tambah Poin</p>
                        </div>

                        <form onSubmit={handleUploadForm}>
                            <div class='content'>
                                <label>Tanggal</label>
                                <input type='date' name='date' onChange={onDatePicked} />

                                <label>Jenis Event</label>
                                <select name='type' onChange={onTypePicked}>
                                    <option>-</option>
                                    {types.length > 0 && renderOption(types)}
                                </select>

                                <label>Nama Event</label>
                                <select name='event' onChange={onEventPicked}>
                                    <option>-</option>
                                    {filteredEvents.map(event => (
                                    <option key={event.id} id={event.id}>{event.name}</option>
                                    ))}
                                </select>

                                <label>Upload Bukti Partisipan</label>
                                <div>
                                    <label class='upload' htmlFor='image'>
                                        <div>
                                            <img src="/assets/images/upload_icon.png" alt='Upload' />
                                            <p>Upload</p>
                                        </div>
                                    </label>
                                    { filename && (<div class='file-uploaded'>{filename}</div>) }
                                    <input type='file' id='image' name='image' accept='image/*' onChange={onImagePicked} />
                                </div>
                                { errorMessage && (<div class="error">{errorMessage}</div>) }
                            </div>
                            <input type='submit' />
                        </form>
                    </div>
                    <navbar-component />
                </div>

            </div>


        </div>
    </div>
</template>
  
  
<script>
import navbarComponent from "@/components/_partials/navbars";

export default {
    name: "HomeUser",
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
        };
    },
    watch: {},
    methods: {
        previousPage() {
            this.$router.go(-1);
            //window.history.back();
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
    },
};
</script>
<style scoped>
@import '../_partials/partial.css';
</style>