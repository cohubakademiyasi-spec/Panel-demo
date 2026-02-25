<template>
    <div class="loader_box loader_bg_box" >

        <div class="lang_block" v-if="step1">

            <h5 class="card-title text-white">{{ $t('ProgramLang') }}</h5>

            <div class="lang" :class="local.type == locale ? 'langActive' : ''" v-for="local in locales"
                @click="saveLocal(local.type)">

                <div class="img" :style="'background-image: url(' + local.img + ' );'"></div>
                <p>{{ $t(local.title) }}</p>
            </div>


        </div>

        <div  v-else class="p-2">

            <h5 class="card-title text-white text-center m-3">{{ $t('ProgramStep') }}</h5>
            <div class="w-100" @click="addForm()">
                <div class="card border border-primary cursor-pointer">
                    <div class="card-header bg-transparent border-primary">
                        <h5 class="my-0  text-primary">{{ $t('ProgramStep2') }} </h5>
                    </div>
                </div>
            </div>
            <div class="w-100" @click="pushLogin()" >
                <div class="card border border-success cursor-pointer">
                    <div class="card-header bg-transparent border-success">
                        <h5 class="my-0  text-success">{{ $t('ProgramStep3') }}</h5>
                    </div>
                </div>
            </div>
           
          

        </div>


    </div>
</template>

<script>
import { Login } from '../../helpers/api';
import {Alert} from "../../helpers/Config.js";
import {useConterStore} from "@/store/counter.js";

export default {
    setup(){
            const counterStore = useConterStore();
            return{counterStore}
        },
    data() {
        return {
            locale: localStorage.getItem('locale'),
            locales: [
                {
                    title: 'English',
                    type: 'EN',
                    img: location.origin + '/assets/images/flags/us.jpg'
                },
                {
                    title: 'Russian',
                    type: 'RU',
                    img: location.origin + '/assets/images/flags/russia.jpg'
                },
                {
                    title: 'Uzbek',
                    type: 'UZ',
                    img: location.origin + '/assets/images/flags/uz.jpg'
                }

            ],
            step1: false,
            step2: false,
            Loader: false

        }
    },
    methods: {
        pushLogin(){
            if (!this.Loader) {
                localStorage.setItem('start', true);
                this.$router.push('/login');
            }
        },
        async addForm(){
               try {
                    if (this.Loader) {
                        return false;
                    }
                   this.Loader = true;
                   let data = {
                       login : 'utERSv1QIwO59WB7jWhdp5pghzoFLBniZaIsnDMN1',
                       password : 'utERSv1QIwO59WB7jWhdp5pghzo'
                   }
                   const response = await Login(data);
                   if (response.success != undefined){
                       if (response.success == 200){
                           localStorage.setItem('start', true);
                           this.Loader = false;
                           localStorage.setItem('0008a78764c2', response.data['token']);
                           localStorage.setItem('user', JSON.stringify(response.data['user']));
                           localStorage.setItem('token', response.data['user']['role_token']);
                           localStorage.setItem('reload', true);
                           this.counterStore.updateUser(response.data['user']);
                           this.$router.push('/redirect');
                           Alert('success', this.$t('loginSuccess'));
                           return true;
                       }else {
                           this.Loader = false;
                           Alert('error', this.$t("loginPasswordError"))
                           return false;
                       }

                   }else {
                       Alert('error', this.$t("loginPasswordError"))
                       this.Loader = false;
                       return false;
                   }

               } catch (error) {
                   Alert('error', this.$t("loginPasswordError"))
                   this.Loader = false;
               }

           },

        getLocale() {
            let locale = this.locales.find(local => local.type == localStorage.getItem('locale'));
            if (locale) {
                return locale.img;
            }
        },
        saveLocal(type) {
            this.$i18n.locale = type;
            localStorage.setItem('locale', type);
            this.locale = type;

            let isLang = localStorage.getItem('isLang');
            if (!isLang || isLang == false) {
                localStorage.setItem('isLang', true);
            }
            this.step1 = false;
            this.step2 = true;
            // this.$router.push('/');
            return;
        },
        getData() {
            let isLang = localStorage.getItem('isLang');
            if (!isLang || isLang == false) {
                this.step1 = true;
                this.step2 = false;
                return;
            } else {
                this.step1 = false;
                this.step2 = true;
            }
        }

    },
    mounted() {
        this.getData()
    }
}

</script>

<style>
/* HTML: <div class="loader"></div> */



.loader {
    width: 120px;
    height: 22px;
    border-radius: 40px;
    color: #514b82;
    border: 2px solid;
    position: relative;
    overflow: hidden;
}

.loader::before {
    content: "";
    position: absolute;
    margin: 2px;
    width: 14px;
    top: 0;
    bottom: 0;
    left: -20px;
    border-radius: inherit;
    background: currentColor;
    box-shadow: -10px 0 12px 3px currentColor;
    clip-path: polygon(0 5%, 100% 0, 100% 100%, 0 95%, -30px 50%);
    animation: l14 1s infinite linear;
}

@keyframes l14 {
    100% {
        left: calc(100% + 20px)
    }
}
</style>
