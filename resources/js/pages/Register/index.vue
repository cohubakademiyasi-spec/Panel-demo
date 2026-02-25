<template>
    <Layout v-if="step == 1">
        <DefaultInput :Label="$t('PharmacyName')" :Pholder="$t('PharmacyName')" Name="name" Type="text" :Validated="errors"
            :Value="name" @onInput="name = $event, delete this.errors.name" />

        <DefaultInput :Label="$t('PhoneNumber')" :Pholder="$t('PhoneNumber')" Name="phone" Type="text" :Validated="errors"
            :Value="counterStore.formatPhoneNumber(phone)" @onInput="phone = counterStore.formatPhoneNumber($event), delete this.errors.phone" />
        <p class="text-warning" >{{ $t('PhoneInfo') }} !</p>
        <div class="text-end">

            <button @click="this.$router.push('/')" class="btn btn-success w-md waves-effect waves-light mx-2" type="submit">
                <i class="bx bx-left-arrow-alt" style="transform: translateY(2px);"></i>
                {{ $t('Exit') }}
            </button>

            <button @click="step1()" class="btn btn-primary w-md waves-effect waves-light " type="submit">
                {{ $t('Next') }}
                <i class="bx bx-right-arrow-alt" style="transform: translateY(2px);"></i>
            </button>
        
        </div>

    </Layout>

    <Layout v-if="step == 2">


        <DefaultInput :Label="$t('Username')" :Pholder="$t('Username')" Name="login" Type="text" :Validated="errors"
            :Value="login" @onInput="login = $event, loginValidator(), delete this.errors.login" />

        <DefaultInput :Label="$t('Password')" :Pholder="$t('Password')" Name="password" Type="password" :Validated="errors"
            :Value="password" @onInput="password = $event, delete this.errors.password" />

        <DefaultInput :Label="$t('ReturnedPassword')" :Pholder="$t('ReturnedPassword')" Name="reset_password"
            Type="password" :Validated="errors" :Value="reset_password"
            @onInput="reset_password = $event, delete this.errors.reset_password" />
        <br>
        <div class="mt-3 d-grid">
            <button :class="Loader && 'disabled'" @click="addForm()" class="btn btn-primary waves-effect waves-light"
                type="submit">{{ $t('Register') }}</button>

            <button @click="this.step = 1" class="btn btn-success w-md waves-effect waves-light my-3" type="submit">
                <i class="bx bx-left-arrow-alt" style="transform: translateY(2px);"></i>
                {{ $t('Exit') }}
            </button>
        </div>

    </Layout>

    <ModalCentered :isClose="false" :Title="$t('LoaderModal')" ModalName="loaderModal" :isModalFooter="false">

        <div class="text-center">
            <div class="spinner-border text-primary m-1" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

    </ModalCentered>
</template>
<script>
import Page from "@/components/Layout/Page.vue";
import Layout from "./layout.vue";
import LoginInput from "@/ui-components/Forms/LoginInput.vue";
import { GetUser, Login, Logout, Register, hasUsername } from "../../helpers/api.js";
import { Alert } from "@/helpers/Config.js"
import DefaultInput from "@/ui-components/Forms/DefaultInput.vue";
import { useConterStore } from "@/store/counter.js";
import ModalCentered from "@/components/all/ModalCentered.vue";
import Swal from 'sweetalert2';

export default {
    components: { DefaultInput, LoginInput, Layout, Page, ModalCentered },
    setup() {
        const counterStore = useConterStore();
        return { counterStore }
    },
    data() {
        return {
            name: '',
            login: '',
            password: '',
            phone: '(998) ',
            reset_password: '',
            isError: false,
            Loader: false,
            errors: [],
            step: 1,
            isUsername: false
        }
    },
    methods: {
        // async getUser(){
        //     const response = await GetUser();
        //     console.log(response)
        //     if (response.success == 200){
        //         this.$router.push('/admin');
        //     }
        // },
        step1() {
            this.errors = [];
            let isError = false;

            if (this.name == '') {
                this.errors['name'] = this.$t('ClinicNameError');
                isError = true;
            }

            if (this.phone.length < 5) {
                this.errors['phone'] = this.$t('PhoneError');
                isError = true;
            }

            if (isError) {
                this.isError = true;
                return false;
            }
            this.step = 2;
        },
        async loginValidator() {
            this.isUsername = false;
            let data = {
                login: this.login
            }
            const response = await hasUsername(data);
            if (response.success == 200) {
                this.isUsername = true;
                return;
            }else if(response.success == 203){
                this.isUsername = false;
                this.errors['login'] = this.$t('UsernameError2')
                this.isError = true;
                this.Loader = false;
                return;
            }

        },
        async addForm() {
            try {
                this.Loader = true;
                this.errors = [];
                let isError = false;

                if (this.reset_password != this.password) {
                    this.errors['password'] = this.$t('PasswordError2');
                    this.errors['reset_password'] = this.$t('PasswordError2');
                    isError = true;
                } else if (this.password.length < 5) {
                    this.errors['password'] = this.$t('PasswordError');
                    isError = true;
                }

                if (this.login.length < 5) {
                    this.errors['login'] = this.$t('UsernameError');
                    isError = true;
                }else if (!this.isUsername) {
                        this.errors['login'] = this.$t('UsernameError2')
                    }

                if (this.phone.length < 5) {
                    this.errors['phone'] = this.$t('PhoneError');
                    isError = true;
                }

                if (isError) {
                    this.isError = true;
                    this.Loader = false;
                    console.log('false');
                    this.counterStore.hiddenModal('loaderModal');
                    return false;
                }
                if (!this.isUsername) {
                        this.errors['login'] = this.$t('UsernameError2');
                        this.Loader = false;
                        this.isError = true;
                        return false;
                }


                let data = {
                    name: this.name,
                    login: this.login,
                    phone: this.phone,
                    password: this.password
                }

                const myModal = new bootstrap.Modal(document.getElementById('loaderModal'));
                myModal.show();

                const response = await Register(data);
                console.log(response);
                if (response.success != undefined) {
                    if (response.success == 200) {

                        localStorage.setItem('0008a78764c2', response.data['token']);
                        localStorage.setItem('user', JSON.stringify(response.data['user']));
                        localStorage.setItem('token', response.data['user']['role_token']);
                        localStorage.setItem('reload', true);
                        this.counterStore.updateUser(response.data['user']);

                        Alert('success', this.$t("AccauntCreated"))
                        this.counterStore.hiddenModal('loaderModal');
                        this.isError = false;

                        Swal.fire({
                            title: this.$t('create') + ' !',
                            text: "",
                            icon: "success"
                        });

                        setTimeout(() => {
                            this.$router.push('/redirect');

                        }, 2000);

                        return;
                    } else if (response.success == 203) {
                        this.counterStore.hiddenModal('loaderModal');
                        this.errors['login'] = this.$t('UsernameError2')
                        this.isError = true;
                        this.Loader = false;
                        return;
                    }

                } {
                    Alert('error', this.$t('formError'));
                    this.counterStore.hiddenModal('loaderModal');
                    this.isError = true;
                    this.Loader = false;
                    return;
                }
                this.counterStore.hiddenModal('loaderModal');

            } catch (error) {
                this.Loader = false;
                this.isError = true;
                this.counterStore.hiddenModal('loaderModal');
                Alert('error', this.$t("ServerError"))
            }

        },
        async getUserLocal() {
            const response = await GetUser();
            this.$router.push('/'); //  sizning hedef rout'ingiz nomi
        }

    },
    mounted() {
        // this.getUser()
    }

}
</script>
