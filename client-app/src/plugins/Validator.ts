type ValidationRules = { [key: string]: [string, string] };
type ValidationState = { [key: string]: boolean };
type Model = { [key: string]: any; Validation: ValidationState };

class ValidateForm {
  private StaticRules: string[] = ['required', 'email', 'image'];
  private rules: ValidationRules;
  private model: Model;
  public messages: { [key: string]: string } = {};
  private is_valid = true;

  constructor(model: Model, rules: ValidationRules) {
    this.rules = rules;
    this.model = model;
  }

  public validate = (): this => {
    if (this.model instanceof Object) {
      for (const field in this.model.Validation) {
        if (
          Object.prototype.hasOwnProperty.call(this.model.Validation, field)
        ) {
          if (
            this.rules[field][0] === 'required' &&
            (this.model[field] == null || this.model[field] === '')
          ) {
            this.messages[field] = this.rules[field][1];
            this.model.Validation[field] = true;
          } else {
            this.model.Validation[field] = false;
          }
        }
      }
    }

    return this;
  };

  public get get_messages(): { [key: string]: string } {
    return this.messages;
  }

  public get is_form_valid(): boolean {
    return Object.values(this.model.Validation).every((f) => f === false);
  }
}

export default ValidateForm;
