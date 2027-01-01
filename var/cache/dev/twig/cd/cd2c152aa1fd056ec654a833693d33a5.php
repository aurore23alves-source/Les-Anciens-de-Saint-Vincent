<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* @Maker/resetPassword/ChangePasswordFormType.tpl.php */
class __TwigTemplate_cfa971f9b02a5c2bf423d707d879bfe0 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/resetPassword/ChangePasswordFormType.tpl.php"));

        // line 1
        yield "<?= \"<?php\\n\" ?>

namespace <?= \$namespace ?>;

<?= \$use_statements ?>

class <?= \$class_name ?> extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder
            ->add(\x27plainPassword\x27, RepeatedType::class, [
                \x27type\x27 => PasswordType::class,
                \x27options\x27 => [
                    \x27attr\x27 => [
                        \x27autocomplete\x27 => \x27new-password\x27,
                    ],
                ],
                \x27first_options\x27 => [
                    \x27constraints\x27 => [
                        new NotBlank(
                            message: \x27Please enter a password\x27,
                        ),
                        new Length(
                            min: 12,
                            minMessage: \x27Your password should be at least ";
        // line 26
        yield (string) $this->escaper->escape((isset($context["limit"]) || array_key_exists("limit", $context) ? $context["limit"] : (function () { throw new RuntimeError('Variable "limit" does not exist.', 26, $this->source); })()), "html", null, true);
        yield " characters\x27,
                            // max length allowed by Symfony for security reasons
                            max: 4096,
                        ),
                        new PasswordStrength(),
                        new NotCompromisedPassword(),
                    ],
                    \x27label\x27 => \x27New password\x27,
                ],
                \x27second_options\x27 => [
                    \x27label\x27 => \x27Repeat Password\x27,
                ],
                \x27invalid_message\x27 => \x27The password fields must match.\x27,
                // Instead of being set onto the object directly,
                // this is read and encoded in the controller
                \x27mapped\x27 => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([]);
    }
}
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "@Maker/resetPassword/ChangePasswordFormType.tpl.php";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  77 => 26,  50 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<?= \"<?php\\n\" ?>

namespace <?= \$namespace ?>;

<?= \$use_statements ?>

class <?= \$class_name ?> extends AbstractType
{
    public function buildForm(FormBuilderInterface \$builder, array \$options): void
    {
        \$builder
            ->add(\x27plainPassword\x27, RepeatedType::class, [
                \x27type\x27 => PasswordType::class,
                \x27options\x27 => [
                    \x27attr\x27 => [
                        \x27autocomplete\x27 => \x27new-password\x27,
                    ],
                ],
                \x27first_options\x27 => [
                    \x27constraints\x27 => [
                        new NotBlank(
                            message: \x27Please enter a password\x27,
                        ),
                        new Length(
                            min: 12,
                            minMessage: \x27Your password should be at least {{ limit }} characters\x27,
                            // max length allowed by Symfony for security reasons
                            max: 4096,
                        ),
                        new PasswordStrength(),
                        new NotCompromisedPassword(),
                    ],
                    \x27label\x27 => \x27New password\x27,
                ],
                \x27second_options\x27 => [
                    \x27label\x27 => \x27Repeat Password\x27,
                ],
                \x27invalid_message\x27 => \x27The password fields must match.\x27,
                // Instead of being set onto the object directly,
                // this is read and encoded in the controller
                \x27mapped\x27 => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver \$resolver): void
    {
        \$resolver->setDefaults([]);
    }
}
", "@Maker/resetPassword/ChangePasswordFormType.tpl.php", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\maker-bundle\\templates\\resetPassword\\ChangePasswordFormType.tpl.php");
    }
}
