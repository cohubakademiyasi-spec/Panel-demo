<?php // In your custom Artisan command file
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
// use File;
use Illuminate\Support\Facades\File;


class MakeCustomModel extends Command
{
    protected $signature = 'make:crud {modelName} {columns*}';
    protected $description = 'Generate migration, model, resource, service, controller, and Vue components for a model';

    public function handle()
    {
        $modelName = $this->argument('modelName');
        $modelNames = $this->argument('modelName').'s';
        $columns = $this->argument('columns');

        // Step 1: Create migration file
        $this->createMigration($modelName, $columns);

        // Step 2: Create model file
        $this->createModel($modelName, $columns);

        // Step 3: Create resource file
        $this->createResource($modelName);

        // Step 4: Create service file
        $this->createService($modelName, $columns, $modelNames);

        // Step 5: Create controller file
        $this->createController($modelName);

        // Step 6: Create Vue files

        $this->createVueFiles($modelName, $columns);
        $this->createVueFile2($modelName, $columns);
        $this->createVueUpdateFile($modelName, $columns);
        

        $this->info("Model files for {$modelName} have been created successfully.");
    }

    private function createMigration($modelName, $columns)
    {
        $migrationName = 'create_' . Str::snake(Str::plural($modelName)) . '_table';

        $migrationContent = "<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('" . Str::snake(Str::plural($modelName)) . "', function (Blueprint \$table) {
            \$table->id();
            // Add clinic_id column
            \$table->bigInteger('clinic_id')->nullable();
";

        foreach ($columns as $column) {
            $migrationContent .= "            \$table->string('{$column}');\n";
        }

        $migrationContent .= "
            \$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('" . Str::snake(Str::plural($modelName)) . "');
    }
};";

        $migrationPath = database_path('migrations') . '/' . date('Y_m_d_His') . '_' . $migrationName . '.php';
        File::put($migrationPath, $migrationContent);
    }

    private function createModel($modelName, $columns)
    {
        $modelContent = "<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class {$modelName} extends Model
{
    use HasFactory;

    // protected \$fillable = ['clinic_id', '" . implode("', '", $columns) . "'];
    protected \$guarded = [];
}";

        $modelPath = app_path('Models') . '/' . $modelName . '.php';
        File::put($modelPath, $modelContent);
    }

    private function createResource($modelName)
    {
        $resourceContent = "<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class {$modelName}Resource extends JsonResource
{
    public function toArray(Request \$request): array
    {
        return parent::toArray(\$request);
    }
}";

        $resourcePath = app_path('Http/Resources') . '/' . $modelName . 'Resource.php';
        File::put($resourcePath, $resourceContent);
    }

    private function createService($modelName, $columns, $modelNames)
    {
        $columnsArray = implode("', '", $columns);
        $columnsArray = implode("', '", $columns);

        $fieldLines = implode(",\n        ", array_map(function($column) {
            return "TextField::make('{$column}')->setRules('required')";
        }, $columns));
        $serviceContent = "<?php

namespace App\Services\Api;

use App\Fields\Store\TextField;
use App\Http\Resources\\{$modelName}Resource;
use App\Models\\{$modelName};

class {$modelName}Service extends AbstractService
{
    protected \$model = {$modelName}::class;
    protected \$resource = {$modelName}Resource::class;
    protected \$columns = ['clinic_id', '{$columnsArray}'];
    protected \$menu = '$modelNames';
    protected \$isClinic = true;

    public function storeFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            {$fieldLines},
        ];
    }

    public function updateFields()
    {
        return [
            TextField::make('clinic_id')->setRules('nullable'),
            {$fieldLines},
        ];
    }

}";

        $servicePath = app_path('Services/Api') . '/' . $modelName . 'Service.php';
        File::put($servicePath, $serviceContent);
    }

    private function createController($modelName)
    {
        $controllerContent = "<?php

namespace App\Http\Controllers\Api;

use App\Services\Api\\{$modelName}Service;

class {$modelName}Controller extends AbstractController
{
    public function __construct({$modelName}Service \$service)
    {
        \$this->service = \$service;
    }
}";

        $controllerPath = app_path('Http/Controllers/Api') . '/' . $modelName . 'Controller.php';
        File::put($controllerPath, $controllerContent);
    }

    private function createVueFiles($modelName, $columns)
    {
        $modelNamePlural = Str::plural($modelName); // Masalan: product -> products
        $modelLower = strtolower($modelName); // product
        $modelLowerPlural = $modelNamePlural; // products
        $modelLowerPlural2 = strtolower($modelNamePlural); // products
        $vueFolderPath = resource_path("js/pages/{$modelLowerPlural}");
        $tdColumns = collect($columns)
        ->map(fn($col) => "<td>{{ item.{$col} }}</td>")
        ->implode("\n\t\t\t\t\t\t");
    
        $translatedTh = collect(['No'])
        ->merge($columns)
        ->merge(['Settings'])
        ->map(fn($col) => '$t(\'' . $col . '\')')
        ->implode(', ');
    
        if (!File::exists($vueFolderPath)) {
            File::makeDirectory($vueFolderPath, 0755, true);
        }
        $event = '$event';
    
        // Template qismi
        $indexVueTemplate = <<<EOT
    <template>
        <Page Title="">
            <div class="row">
                <BasicTable :Th="[{$translatedTh}]"  :Title="\$t('{$modelNamePlural}')" Col="col-lg-12">
                    <template v-slot:inputs>
                        <DefaultInput Class="col-lg-3 col-sm-2 search_input" Label="" Name="name" Type="text" Pholder="Search..." @onInput="search(\$event)" />
                        <DefaultSelect Label="" Class="col-lg-2 col-sm-2" @onInput="this.paginateCount = \$event, this.indexPaginates()">
                            <option value="10" selected>{{ \$t('NumberDownloads') }}</option>
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </DefaultSelect>
                    </template>
                    <template v-slot:buttons>
                        <PrimaryBtn v-if="counterStore.hasRole('{$modelLowerPlural}-create')" role="button" data-bs-toggle="modal" data-bs-target="#{$modelLower}Create">{{ \$t('Create') }}</PrimaryBtn>
                    </template>
                    <tr v-for="(item, i) in items">
                        <td>{{ ((current_page - 1) * paginateCount) +  i + 1 }}</td>
                        {$tdColumns}
                        <td>
                            <PrimaryIconBtn v-if="counterStore.hasRole('{$modelLowerPlural}-update')" @click="this.item = item" Icon="bx bx-edit-alt" Modal="{$modelLower}Update"/>
                            <PrimaryIconBtn @click="this.router.push({path:'/admin/{$modelLowerPlural}/show', query:{id: item.id}})" Icon="bx bx-show"/>
                            <PrimaryIconBtn v-if="counterStore.hasRole('{$modelLowerPlural}-delete')" @click="this.delete(item.id)" class="bg-danger border-danger" Icon="bx bx-trash-alt"/>
                        </td>
                    </tr>
                    <Paginate Cols="5" v-if="last_page != 1" :currentPage="this.current_page" :totalPages="this.last_page" @changePage="indexPaginates($event)" />
                    <GrowingLoader v-if="loader" Cols="5"/>
                </BasicTable>
            </div>
            <Update :Item="item" @onUpdate="indexPaginates(this.current_page)" />
            <Create @onCreate="indexPaginates(this.current_page)" />
        </Page>
    </template>
    EOT;
    
        // Script qismi
        $indexVueScript = <<<EOT
    <script>
    import Page from "@/components/layout/Page.vue";
    import {ApiError} from "@/helpers/Config.js";
    import {Alert} from "@/helpers/Config.js";
    import {useConterStore} from "@/store/counter.js";
    import BasicTable from "@/components/all/BasicTable.vue";
    import {{$modelLowerPlural2}, {$modelLower}Create, {$modelLower}Search, {$modelLower}Update, {$modelLower}Show, {$modelLower}Delete, {$modelLower}Paginates, {$modelLower}Actives, {$modelLower}OrderBys} from "@/helpers/api.js";
    import GrowingLoader from "@/components/all/GrowingLoader.vue";
    import PrimaryButton from "@/components/all/PrimaryButton.vue";
    import PrimaryIconBtn from "@/components/all/PrimaryIconBtn.vue";
    import ModalCentered from "@/components/all/ModalCentered.vue";
    import Update from "./update.vue";
    import Create from "./create.vue";
    import PrimaryBtn from "@/components/all/PrimaryBtn.vue";
    import DefaultInput from "@/ui-components/Forms/DefaultInput.vue";
    import Paginate from "@/components/all/Paginate.vue";
    import DefaultSelect from "@/ui-components/Forms/DefaultSelect.vue";
    
    export default {
        components: {
            DefaultSelect,
            Paginate,
            DefaultInput,
            PrimaryBtn,
            ModalCentered,
            PrimaryIconBtn,
            PrimaryButton,
            GrowingLoader,
            BasicTable,
            Page,
            Update,
            Create
        },
        setup() {
            const counterStore = useConterStore();
            return { counterStore };
        },
        data() {
            return {
                items: [],
                item: [],
                paginateCount: 10,
                last_page: 1,
                current_page: 1,
                column: 'id',
                type: 'desc',
                errors: [],
                loader: false,
            };
        },
        methods: {
            async index() {
                try {
                    const response = await {$modelLowerPlural2}();
                    this.items = response.data;
                } catch (error) {
                    ApiError(this, error);
                }
            },
            async indexActives() {
                try {
                    const response = await {$modelLower}Actives(this.paginateCount);
                    this.items = response.data;
                } catch (error) {
                    ApiError(this, error);
                }
            },
            async indexPaginates(page = 1) {
                try {
                    this.loader = true;
                    const response = await {$modelLower}Paginates(this.paginateCount, page);
                    this.current_page = response.data.pagination.current_page;
                    this.last_page = response.data.pagination.last_page;
                    this.items = response.data.items;
                    this.loader = false;
                } catch (error) {
                    ApiError(this, error);
                    this.loader = false;
                }
            },
            async orderBys() {
                try {
                    const response = await {$modelLower}OrderBys(this.column, this.type);
                    this.items = response.data;
                } catch (error) {
                    ApiError(this, error);
                }
            },
            async show(id) {
                try {
                    const response = await {$modelLower}Show(id);
                    this.item = response.data;
                } catch (error) {
                    ApiError(this, error);
                }
            },
            async create() {
                try {
                    let data = {};
                    const response = await {$modelLower}Create(data);
                    if (response.status) {
                        Alert('success', this.\$t('create'));
                        return true;
                    }
                    this.errors = response.errors;
                    Alert('error', this.\$t('formError'));
                    return false;
                } catch (error) {
                    ApiError(this, error);
                    return false;
                }
            },
            async update() {
                try {
                    let data = {};
                    const response = await {$modelLower}Update(data);
                    if (response.status) {
                        Alert('success', this.\$t('update'));
                        return true;
                    }
                    this.errors = response.errors;
                    Alert('error', this.\$t('formError'));
                    return false;
                } catch (error) {
                    ApiError(this, error);
                    return false;
                }
            },
            async search(text = '') {
                try {
                    this.loader = true;
                    if (text === '') {
                        this.indexPaginates();
                        return true;
                    }
                    const response = await {$modelLower}Search(text);
                    this.items = response.data;
                    this.loader = false;
                    if (!response.status) {
                        Alert('error', this.\$t('formError'));
                        return false;
                    }
                    return true;
                } catch (error) {
                    ApiError(this, error);
                    this.loader = false;
                    return false;
                }
            },
            async delete(id) {
                try {
                    if (!confirm(this.\$t('DeleteAlert'))) {
                        return false;
                    }
                    const response = await {$modelLower}Delete(id);
                    if (response.status) {
                        this.indexPaginates(this.current_page);
                        Alert('success', this.\$t('delete'));
                        return true;
                    }
                    Alert('error', this.\$t('formError'));
                    return false;
                } catch (error) {
                    ApiError(this, error);
                    return false;
                }
            },
        },
        mounted() {
            this.indexPaginates();
        },
    };
    </script>
    EOT;
    
        $indexVueFullContent = $indexVueTemplate . "\n\n" . $indexVueScript;
        File::put("{$vueFolderPath}/index.vue", $indexVueFullContent);
    }

    /**
 * Author: Muhammadali
 * Dinamik Vue komponent generatori
 */
function createVueFile2(string $name, array $fields)
{
    $componentName = ucfirst($name);
    $modelPath = $name . 's';
    $modalName = strtolower($name) . 'Create';
    $modelName = $name . 'Create';
    $modelNamePlural = Str::plural($modelName); // Masalan: product -> products
        $modelLower = strtolower($modelName); // product
        $modelLower2 = strtolower($name); // product
        $modelLowerPlural = strtolower($modelNamePlural); // products
    $vueFolderPath = resource_path("js/pages/{$modelPath}");


    // Inputlar
    $inputsHtml = '';
    foreach ($fields as $field) {
        $label = ucfirst($field);
        $inputsHtml .= <<<HTML
            <DefaultInput
                :Label="\$t('$field')"
                Name="$field"
                Type="text"
                :Validated="errors"
                :Value="$field"
                @onInput="$field = \$event, delete this.errors.$field"
            />

HTML;
    }

    // data() ichidagi fieldlar
    $dataFields = '';
    foreach ($fields as $field) {
        $dataFields .= "            $field: '',\n";
    }

    // create methodidagi formData
    $formData = '';
    foreach ($fields as $field) {
        $formData .= "                $field: this.$field,\n";
    }

    // save() ichidagi resetlar
    $resetFields = '';
    foreach ($fields as $field) {
        $resetFields .= "            this.$field = '';\n";
    }

    // show() ichidagi qiymatlar
    $showFields = '';
    foreach ($fields as $field) {   
        $showFields .= "                this.$field = response.data.$field;\n";
    }

    // Final Vue Component
    $vue = <<<VUE
<template>
    <ModalCentered :Title="\$t('Create')" ModalName="$modalName" :isModalFooter="false">
        <div class="row">
            <BaseBox Col="col-xl-12" Title="">
                <!-- 
                <ImageInput
                    :Title="\$t('ProfilPhoto')"
                    Name="{$modalName}Image"
                    @{$modalName}Image="image = \$event, delete this.errors.image"
                    :Validated="errors"
                />
                 -->

                <div class="row">
$inputsHtml                </div>
            </BaseBox>

            <BtnBox>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ \$t('Close') }}</button>&nbsp;&nbsp;
                <PrimaryBtn :Loader="loader" @onButton="create()">{{ \$t('Save') }}</PrimaryBtn>
            </BtnBox>
        </div>
    </ModalCentered>
</template>

<script>
import Page from "@/components/layout/Page.vue";
import { ApiError, Alert } from "@/helpers/Config.js";
import DefaultInput from "@/ui-components/Forms/DefaultInput.vue";
import {
    {$modelLower2}Create,
    {$modelLower2}Show
} from "@/helpers/api.js";
import PrimaryButton from "@/components/all/PrimaryButton.vue";
import { useConterStore } from "@/store/counter.js";
import ModalCentered from "@/components/all/ModalCentered.vue";
import BtnBox from "@/components/all/BtnBox.vue";
import PrimaryBtn from "@/components/all/PrimaryBtn.vue";
import DefaultSelect from "@/ui-components/Forms/DefaultSelect.vue";
import ImageInput from "@/components/all/ImageInput.vue";

export default {
    components: {
        ImageInput,
        DefaultSelect,
        PrimaryBtn,
        BtnBox,
        ModalCentered,
        PrimaryButton,
        DefaultInput,
        Page
    },
    setup() {
        const counterStore = useConterStore();
        return { counterStore };
    },
    props: {
        Item: Object
    },
    data() {
        return {
            items: [],
            item: [],
            paginateCount: 10,
            column: 'id',
            type: 'desc',
            errors: [],
            loader: false,
            image: '',
$dataFields        };
    },
    methods: {
        async show(id) {
            try {
                const response = await {$modelLower2}Show(id);
                this.item = response.data;
$showFields            } catch (error) {
                ApiError(this, error);
            }
        },
        async save() {
            this.item = '';
$resetFields        },
        async create() {
            try {
                this.loader = true;
                let data = {
$formData                };

                const response = await {$modelLower2}Create(data);
                if (response.status) {
                    Alert('success', this.\$t('create'));
                    this.save();
                    this.loader = false;
                    this.counterStore.hiddenModal('$modalName');
                    this.\$emit('onCreate', true);
                    return true;
                }
                this.errors = response.errors;
                Alert('error', this.\$t('formError'));
                this.loader = false;
                return false;
            } catch (error) {
                ApiError(this, error);
                this.loader = false;
                return false;
            }
        }
    },
    watch: {
        Item() {
            this.save();
        }
    }
}
</script>


<style scoped>
</style>
VUE;
    $indexVueFullContent = $vue;
    File::put("{$vueFolderPath}/create.vue", $indexVueFullContent);
}

function createVueUpdateFile(string $name, array $fields)
{
    $componentName = ucfirst($name);
    $modelPath = $name . 's';
    $modalName = strtolower($name) . 'Update';
    $modelName = $name . 'Update';
    $modelLower = strtolower($modelName); // supplierupdate
    $modelLower2 = strtolower($name);     // supplier
    $modelLowerPlural = strtolower(Str::plural($modelName)); // supplierupdates
    $vueFolderPath = resource_path("js/pages/{$modelPath}");

    // Inputlar
    $inputsHtml = '';
    foreach ($fields as $field) {
        $label = ucfirst($field);
        $inputsHtml .= <<<HTML
                    <DefaultInput
                        :Label="\$t('$field')"
                        Name="$field"
                        Type="text"
                        :Validated="errors"
                        :Value="$field"
                        @onInput="$field = \$event, delete this.errors.$field"
                    />

HTML;
    }

    // data() ichidagi fieldlar
    $dataFields = '';
    foreach ($fields as $field) {
        $dataFields .= "            $field: '',\n";
    }

    // show() ichidagi qiymatlar
    $showFields = '';
    foreach ($fields as $field) {
        $showFields .= "                this.$field = response.data.$field;\n";
    }

    // save() ichidagi qiymatlar
    $saveFields = '';
    foreach ($fields as $field) {
        $saveFields .= "            this.$field = data.$field;\n";
    }

    // update() ichidagi formData
    $formData = '';
    foreach ($fields as $field) {
        $formData .= "                    $field: this.$field,\n";
    }

    // Final Vue Component
    $vue = <<<VUE
<template>
    <ModalCentered :Title="\$t('Update')" ModalName="$modalName" :isModalFooter="false">
        <div class="row">
            <BaseBox Col="col-xl-12" Title="">
                <!-- 
                <ImageInput
                    :Title="\$t('ProfilPhoto')"
                    Name="{$modalName}Image"
                    @{$modalName}Image="image = \$event, delete this.errors.image"
                    :Validated="errors"
                    :Image="image"
                />
                 -->

                <div class="row">
$inputsHtml                </div>
            </BaseBox>

            <BtnBox>
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">{{ \$t('Close') }}</button>&nbsp;&nbsp;
                <PrimaryBtn :Loader="loader" @onButton="update()">{{ \$t('Save') }}</PrimaryBtn>
            </BtnBox>
        </div>
    </ModalCentered>
</template>

<script>
import Page from "@/components/layout/Page.vue";
import { ApiError, Alert } from "@/helpers/Config.js";
import DefaultInput from "@/ui-components/Forms/DefaultInput.vue";
import {
    {$modelLower2}Update,
    {$modelLower2}Show
} from "@/helpers/api.js";
import PrimaryButton from "@/components/all/PrimaryButton.vue";
import { useConterStore } from "@/store/counter.js";
import ModalCentered from "@/components/all/ModalCentered.vue";
import BtnBox from "@/components/all/BtnBox.vue";
import PrimaryBtn from "@/components/all/PrimaryBtn.vue";
import DefaultSelect from "@/ui-components/Forms/DefaultSelect.vue";
import ImageInput from "@/components/all/ImageInput.vue";

export default {
    components: {
        ImageInput,
        DefaultSelect,
        PrimaryBtn,
        BtnBox,
        ModalCentered,
        PrimaryButton,
        DefaultInput,
        Page
    },
    setup() {
        const counterStore = useConterStore();
        return { counterStore };
    },
    props: {
        Item: Object
    },
    data() {
        return {
            items: [],
            item: [],
            paginateCount: 10,
            column: 'id',
            type: 'desc',
            errors: [],
            loader: false,
            image: '',
$dataFields        };
    },
    methods: {
        async show(id) {
            try {
                const response = await {$modelLower2}Show(id);
                this.item = response.data;
$showFields            } catch (error) {
                ApiError(this, error);
            }
        },
        save(data) {
            this.item = data;
$saveFields        },
        async update() {
            try {
                this.loader = true;
                let data = {
$formData                };

                const response = await {$modelLower2}Update(this.Item.id, data);
                if (response.status) {
                    this.show(response.data.id);
                    Alert('success', this.\$t('update'));
                    this.loader = false;
                    this.counterStore.hiddenModal('$modalName');
                    this.\$emit('onUpdate', true);
                    return true;
                }
                this.errors = response.errors;
                Alert('error', this.\$t('formError'));
                this.loader = false;
                return false;
            } catch (error) {
                ApiError(this, error);
                this.loader = false;
                return false;
            }
        }
    },
    watch: {
        Item() {
            this.save(this.Item);
        }
    }
}
</script>

<style scoped>
</style>
VUE;

    File::put("{$vueFolderPath}/update.vue", $vue);
}


    
}
