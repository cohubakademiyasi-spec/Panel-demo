<template>
    
    <Page Title=""> 
        <br>
    <h1 class="text-center font-size-20">{{ $t('ApplicationText') }}</h1>
    <p class="text-center font-size-15">{{ $t('ApplicationText') }}</p>
    <div class="application_box">   
    
        <div v-for="(video, index) in videos" class="col-lg-6 px-3 ">
            <div class="card cursor-pointer">
                <div class="row no-gutters align-items-center " style="--bs-gutter-x: 0px;">
                    <div class="col-md-4">
                        <img class="card-img img-fluid" src="http://127.0.0.1:8000/assets/images/small/img-2.jpg"
                            alt="Card image">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title">{{ index+1 }}. {{ video.title }}</h5>
                            <p class="card-text">{{ video.text }}</p>
                        </div>
                    </div>
                </div>
            </div>
   </div>

    </div>
    </Page>

</template>
<script>
import Page from "@/components/layout/Page.vue";
export default {
    components: {Page},
    data() {
        return {
            videos: [
                {
                    title: "Dasturda ro'yxatdan o'tish va boshqaruv paneli",
                    text: 'This is a wider card with supporting text below as a natural lead-in to additional content.',
                    url: '/'
                },
                {
                    title: "Xodimlar bo'limi bilan tanishish",
                    text: 'This is a wider card with supporting text below as a natural lead-in to additional content.',
                    url: '/'
                }
            ],
        }
    },

    mounted() {
    }
}
</script>
<style>

    .application_box{
        display: flex;
        flex-wrap: wrap;
    }
</style>
