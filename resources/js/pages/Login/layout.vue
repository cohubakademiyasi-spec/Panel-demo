<template>
    <div class="account-pages pt-sm-5 mb-0 loader_bg_box">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card overflow-hidden">
                        <div class="bg-primary-subtle">
                            <div class="row">
                                <div class="col-7">
                                    <div class="text-primary p-4">
                                        <h5 class="text-primary">{{$t('WelcomeBack')}}</h5>
                                        <p>{{$t('EnterLogin')}}</p>
                                    </div>
                                </div>
                                {{}}
                                <div class="col-5 align-self-end">
                                    <img :src="counterStore.baseUrl + '/assets/images/profile-img.png'" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="auth-logo">
                                <a  class="auth-logo-light">
                                    <div class="avatar-md profile-user-wid mb-4">
                                            <span class="avatar-title rounded-circle bg-light">
                                                <img :src="counterStore.baseUrl + '/Photos/company-logo.png'" alt="" class="rounded-circle" height="34">
                                            </span>
                                    </div>
                                </a>

                                <a href="index.html" class="auth-logo-dark">
                                    <div class="avatar-md profile-user-wid mb-4">
                                            <span class="avatar-title rounded-circle bg-light">
                                                <img :src="counterStore.baseUrl +'/Photos/company-logo.png'" alt="" class="rounded-circle" height="34">
                                            </span>
                                    </div>
                                </a>
                            </div>
                            <div class="p-2">
                                    <slot>

                                    </slot>
                            </div>
                            <div class="mt-2 text-center">
                                <div>
                                    <p>© {{$t('PoweredByCodingCosmos')}}.</p>
                                    <p>
                                    
                                    {{ $t('NoRegister') }} ? <a @click="this.$router.push('/register')" class="fw-medium text-primary"> {{ $t('Register') }}. </a>

                                     </p>
                                     <p>
                                        <a href="https://t.me/idroksoft" target="_blank" class="fw-medium text-primary">
                                            {{ $t('Help') }}
                                        </a> | 
                                        <a @click="this.$emit('onCopy', true)"  target="_blank" class="fw-medium text-info cursor-pointer">
                                            {{ $t('DemoProgram') }}
                                        </a>| 
                                        <a href="https://t.me/idrok_soft" target="_blank" class="fw-medium text-success">
                                            {{ $t('News') }}
                                        </a>
                                        
                                     </p>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- <div class="col-lg-12 m-0 cursor-pointer" @click="this.$emit('onCopy', true)">
                        <div class="card border border-success m-0">
                            <div class="card-header bg-transparent border-success d-flex justify-content-between align-items-center">
                                <h5 class="my-0 text-success"><i class="mdi mdi-account me-3"></i>Admin</h5>
                                <h5  class="my-0 text-success"><i class="mdi mdi-content-copy"></i></h5>
                            </div>

                        </div>
                    </div> -->


                </div>
            </div>
        </div>
    </div>
</template>
<script >
import {useConterStore} from "@/store/counter.js";
export default
{
    setup(){
        const counterStore = useConterStore();
        return{counterStore}
    },
}
</script>
