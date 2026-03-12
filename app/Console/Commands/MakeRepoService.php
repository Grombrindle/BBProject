<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Filesystem\Filesystem;

class MakeRepoService extends Command
{
    protected $signature = 'make:repo-service {model}';
    protected $description = 'Create repository and service classes for a model';

    protected $files;

    public function __construct(Filesystem $files)
    {
        parent::__construct();
        $this->files = $files;
    }

    public function handle()
    {
        $model = $this->argument('model');
        $modelClass = "App\\Models\\$model";
        if (!class_exists($modelClass)) {
            $this->error("Model $modelClass does not exist.");
            return;
        }

        $this->createRepository($model);
        $this->createService($model);

        $this->info("Repository and Service for $model created successfully.");
    }

    protected function createRepository($model)
    {
        $path = app_path("Repositories/{$model}Repository.php");
        if ($this->files->exists($path)) {
            $this->warn("Repository already exists: $path");
            return;
        }
        $stub = $this->getRepositoryStub($model);
        $this->files->ensureDirectoryExists(dirname($path));
        $this->files->put($path, $stub);
        $this->line("Created repository: $path");
    }

    protected function createService($model)
    {
        $path = app_path("Services/{$model}Service.php");
        if ($this->files->exists($path)) {
            $this->warn("Service already exists: $path");
            return;
        }
        $stub = $this->getServiceStub($model);
        $this->files->ensureDirectoryExists(dirname($path));
        $this->files->put($path, $stub);
        $this->line("Created service: $path");
    }

    protected function getRepositoryStub($model)
    {
        $modelLower = Str::camel($model);
        return "<?php

namespace App\Repositories;

use App\Models\\{$model};
use Illuminate\Pagination\LengthAwarePaginator;

class {$model}Repository
{
    /**
     * Find model by id.
     *
     * @param int \$id
     * @return {$model}|null
     */
    public function find(int \$id): ?{$model}
    {
        return {$model}::find(\$id);
    }

    /**
     * Create a new model.
     *
     * @param array \$data
     * @return {$model}
     */
    public function create(array \$data): {$model}
    {
        return {$model}::create(\$data);
    }

    /**
     * Update an existing model.
     *
     * @param int \$id
     * @param array \$data
     * @return {$model}
     * @throws \Exception
     */
    public function update(int \$id, array \$data): {$model}
    {
        \$model = \$this->find(\$id);
        if (!\$model) {
            throw new \Exception(\"{$model} not found\");
        }
        \$model->update(\$data);
        return \$model->fresh();
    }

    /**
     * Delete a model.
     *
     * @param int \$id
     * @return bool
     * @throws \Exception
     */
    public function delete(int \$id): bool
    {
        \$model = \$this->find(\$id);
        if (!\$model) {
            throw new \Exception(\"{$model} not found\");
        }
        return \$model->delete();
    }

    /**
     * Paginate models with optional filters.
     *
     * @param int \$perPage
     * @param array \$filters
     * @return LengthAwarePaginator
     */
    public function paginate(int \$perPage = 15, array \$filters = []): LengthAwarePaginator
    {
        \$query = {$model}::query();

        // Apply filters dynamically (customize as needed)
        foreach (\$filters as \$field => \$value) {
            if (in_array(\$field, (new {$model})->getFillable())) {
                \$query->where(\$field, \$value);
            }
        }

        return \$query->paginate(\$perPage);
    }
}
";
    }

    protected function getServiceStub($model)
    {
        return "<?php

namespace App\Services;

use App\Models\\{$model};
use App\Repositories\\{$model}Repository;
use Illuminate\Pagination\LengthAwarePaginator;

class {$model}Service
{
    protected \$repository;

    public function __construct({$model}Repository \$repository)
    {
        \$this->repository = \$repository;
    }

    /**
     * Get a model by ID.
     *
     * @param int \$id
     * @return {$model}
     * @throws \Exception
     */
    public function get(int \$id): {$model}
    {
        \$model = \$this->repository->find(\$id);
        if (!\$model) {
            throw new \Exception(\"{$model} not found\");
        }
        return \$model;
    }

    /**
     * Create a new model.
     *
     * @param array \$data
     * @return {$model}
     */
    public function create(array \$data): {$model}
    {
        // Add business logic/validation here
        return \$this->repository->create(\$data);
    }

    /**
     * Update a model.
     *
     * @param int \$id
     * @param array \$data
     * @return {$model}
     */
    public function update(int \$id, array \$data): {$model}
    {
        // You could add logic here (e.g., check permissions)
        return \$this->repository->update(\$id, \$data);
    }

    /**
     * Delete a model.
     *
     * @param int \$id
     * @return bool
     */
    public function delete(int \$id): bool
    {
        // You could add logic (e.g., prevent deletion if has related records)
        return \$this->repository->delete(\$id);
    }

    /**
     * List models with pagination and filters.
     *
     * @param array \$filters
     * @param int \$perPage
     * @return LengthAwarePaginator
     */
    public function list(array \$filters = [], int \$perPage = 15): LengthAwarePaginator
    {
        return \$this->repository->paginate(\$perPage, \$filters);
    }
}
";
    }
}