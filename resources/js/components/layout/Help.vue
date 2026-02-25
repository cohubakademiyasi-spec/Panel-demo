<template>
    <div v-if="open" class="help_btn_box" @click="open = false">
       
    </div>
    <div class="help_btn" @click="open = true" >
            <i class="bx bx-question-mark"></i>
            <div class="list_box" v-if="open">

            <a href="https://t.me/idrok_soft" type="button" class="btn btn-primary waves-effect waves-light w-100">
                <i class="bx bxl-telegram font-size-16 align-middle me-2"></i> {{ $t('ProgramNews') }}
            </a>
            <a  href="https://t.me/idroksoft" type="button" class="btn btn-danger waves-effect waves-light w-100">
                <i class="bx bx-error-alt font-size-16 align-middle me-2"></i> 
                {{ $t('HelpError') }}
               
            </a>

            <a href="https://t.me/idrok_soft" type="button" class="btn btn-success waves-effect waves-light w-100">
                <i class="bx bx-book-open font-size-16 align-middle me-2"></i> 
                {{ $t('AboutProgram') }}
            </a>

            <!-- <button @click="this.$router.push('/admin/applications')" type="button" class="btn btn-success waves-effect waves-light w-100">
                <i class="bx bx-book-open font-size-16 align-middle me-2"></i> 
                {{ $t('AboutProgram') }}
            </button> -->

            <button type="button" class="btn btn-warning waves-effect waves-light w-100">
                <i class="bx bx-money font-size-16 align-middle me-2"></i> {{ $t('ToppingBalance') }}
            </button>

        </div>
    </div>
   
</template>
<script>
export default {
    data(){return{
        open: false
    }}
}
</script>
<style lang="">
    
</style>