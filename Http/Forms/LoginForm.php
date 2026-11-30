<?php
    namespace Http\Forms;
    use Core\Validate;
    use Core\ValidationException;

    class LoginForm {
        protected $errors=[];

        public function __construct(public array $attributes){
        
            if(!Validate::email($attributes['email'])){
              $this->errors['email']='Invalid email';
            }

            if(!Validate::string($attributes['password'], 7, 255)){
               $this->errors['password']= 'Password must be between 7 and 255';
             }

          //  return empty($this -> errors);

        }

        public static function validate($attributes) 
        {

           $instance = new static($attributes);

           return $instance->failed() ? $instance->throw() : $instance;

        }

        public function throw(){

           ValidationException::throw($this->errors(), $this->attributes);

        }
        

        public function failed(){

            return count($this->errors);

        }

        public function errors(){
            
            return $this->errors;
        }

        public function error($key, $message){

            $this->errors[$key] = $message;

            return $this;
        }


    }