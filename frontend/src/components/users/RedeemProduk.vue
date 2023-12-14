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
                <div class="navbars-body section-home">
                    <div class="header">
                        <img @click="previousPage" src="/assets/images/icon_back.png" alt="Back Icon" />
                        Poin Anda : {{ detailUser.point }}
                    </div>

                    <div class="section-point">
                        <p>Redeem Poin</p>
                        <slick ref="slick" :options="slickOptions">
                            <div v-for="product in products" :key="product.id">
                                <img :src="product.image" alt="Product Image" class="product-image">
                                <div class="detail-info">{{ product.nama }}</div>
                                <div class="detail-poin">{{ product.point }} Points</div>
                                <div class="detail-available">{{ product.stok > 0 ? "Available" : "Empty" }}</div>
                                <button @click="exchangePoints(product.id,product.nama,product.point)" class="exchange-button">Exchange Points</button>
                            </div>

                            <!-- Custom Previous Button -->
                            <div slot="prevArrow" class="custom-prev-arrow">
                                <!-- You can use icons or custom content for the button -->
                                <i class="fas fa-chevron-left"></i>
                            </div>

                            <!-- Custom Next Button -->
                            <div slot="nextArrow" class="custom-next-arrow">
                                <!-- You can use icons or custom content for the button -->
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </slick>

                    </div>

                    <div v-if="show" class="section-point" style="margin-top:0px !important;">
                        <form @submit.prevent="submitData" class="section-edit-profile">
                            <div class="overlay-container">
                                <label>Produk</label>
                                <input type="text" name='produk' v-model="forms.produk" />
                            </div>
                            <div class="overlay-container">
                                <label>Nama</label>
                                <input type="text" name='name' v-model="forms.nama_lengkap" />
                            </div>

                            <div class="overlay-container">
                                <label>No. Handphone</label>
                                <input type="tel" name='phone' v-model="forms.wa" />
                            </div>

                            <div class="overlay-container">
                                <label>Alamat Lengkap</label>
                                <textarea type="text" name='address' v-model="forms.alamat_lengkap" />
                            </div>

                            <button class="btn btn-primary btn-sm" type="submit">
                                <i class="link-icon" data-feather="save"></i>
                                Submit
                            </button>

                        </form>
                    </div>


                </div>
                <navbar-component page="home" />

            </div>


        </div>
    </div>
</template>
  
  
<script>
import navbarComponent from "@/components/_partials/navbars";
import Slick from 'vue-slick';
import 'slick-carousel/slick/slick.css';

export default {
    name: "RedeemUser",
    components: {
        "navbar-component": navbarComponent,
        Slick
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
            products: [],
            show: false,
            slickOptions: {
                arrows: false,
                slidesToShow: 1,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 3000,
                // prevArrow: '<button class="slick-prev" aria-label="Previous" title="Previous">Previous</button>',
                // nextArrow: '<button class="slick-next" aria-label="Next" title="Next">Next</button>',
            },
            forms: [],
        };
    },
    watch: {},
    methods: {
        submitData() {
            this.isLoading = true
            let formData = new FormData();

            formData.append("produk", this.forms.produk);
            formData.append("produk_id", this.forms.produk_id);
            formData.append("point", this.forms.point);
            formData.append("nama_lengkap", this.forms.nama_lengkap);
            formData.append("wa", this.forms.wa);
            formData.append("alamat_lengkap", this.forms.alamat_lengkap);

            const baseURI = this.$settings.endPoint + "redeem-produk/create";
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

       
        changeShow() {
            if (this.show === false) {
                this.show = true
            } else {
                this.show = false
            }
            this.slickOptions.autoplay = false
        },
        previousPage() {
            this.$router.go(-1);
            //window.history.back();
        },
        exchangePoints(productId,productNama,productPoint) {
            this.changeShow()
            this.forms.produk_id = productId
            this.forms.produk = productNama  
            this.forms.point = productPoint           
        },
        fetchIt() {
            const userDatas = this.$getUserInfo();
            this.detailUser = userDatas.sub;
        },
        loadProduct() {
            const baseURI = this.$settings.endPoint + "master-produk/get-produk";

            //var columnFilters = this.serverParams.columnFilters;
            this.isLoading = true;
            return this.$http
                .get(
                    baseURI,
                    { timeout: 10000 }
                )
                .then((response) => {
                    this.isLoading = false;
                    this.products = response.data.datas;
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
        this.loadProduct();
    },
};
</script>
<style scoped>
@import '../_partials/partial.css';

.detail-info {
    font-style: normal;
    font-weight: 600;
    font-size: 16px;
    line-height: 33px;
    color: #295985;
}

.detail-poin {
    font-style: normal;
    font-weight: 300;
    font-size: 16px;
    color: #092641;
}

.detail-available {
    font-style: normal;
    font-weight: 300;
    font-size: 13px;
    color: #0c862b;
}

.section-home {
    padding: 16px 24px;
}

.section-home p {
    font-style: normal;
    font-weight: 900;
    font-size: 24px;
    line-height: 33px;

    color: #295985;
    margin: 0px;
    padding: 16px 22px 0px 22px;
}

.section-home .header {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    align-items: center;
}

.section-home .header img {
    width: 24px;
    height: 24px;
    cursor: pointer;
}

.product-slide {
    position: relative;
}

.product-image {
    width: 100%;
    height: 250px;
}

.product-details {
    position: absolute;
    bottom: 20px;
    left: 20px;
    color: #fff;
}

.product-details h3 {
    margin: 0;
}

.exchange-button {
    background-color: #4f3387;
    color: #fff;
    border: none;
    padding: 10px;
    cursor: pointer;
    font-size: 16px;
    transition: background-color 0.3s;
}

.exchange-button:hover {
    background-color: #45a049;
}

.custom-prev-arrow,
.custom-next-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    font-size: 24px;
    color: #fff;
    background-color: #333;
    padding: 10px;
    cursor: pointer;
    border: none;
    outline: none;
}

.custom-prev-arrow {
    left: 10px;
}

.custom-next-arrow {
    right: 10px;
}
</style>