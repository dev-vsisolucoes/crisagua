<?php

abstract class ApiBaseController implements DBAction {
    protected $Response;
    protected $Request;
    protected $Model;
    
    public function __construct($data, $model) {
        $this->Response = new ApiResponse(200, "OK");
        
        $reflectionClass = new ReflectionClass($model);
        
        $parentClass = $reflectionClass->getParentClass();
        
        if($parentClass) {
            $properties = $parentClass->getProperties();

            foreach ($properties as $property) {
                $property->setAccessible(true);
                
                $propertyName = lcfirst($property->getName());
                
                $property->setValue($model, $data[$propertyName]);
            }
        }

        $this->Model = $model;
        $this->Request = $data;
    }
    
    public function add() {
        
    }

    public function update() {
        
    }

    public function delete() {
        
    }

    public function find() {
        
    }

    public function enum() {
        
    }    
}
