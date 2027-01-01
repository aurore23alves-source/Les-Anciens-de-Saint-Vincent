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

/* @Maker/controller/Controller.tpl.php */
class __TwigTemplate_25d0a1b147d5495604a619338d0c8969 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/controller/Controller.tpl.php"));

        // line 1
        yield "<?= \"<?php\\n\" ?>

namespace <?= \$class_data->getNamespace(); ?>;

<?= \$class_data->getUseStatements(); ?>

<?= \$class_data->getClassDeclaration(); ?>

{
<?= \$generator->generateRouteForControllerMethod(\$route_path, \$route_name); ?>
    public function <?= \$method_name ?>(): <?php if (\$with_template) { ?>Response<?php } else { ?>JsonResponse<?php } ?>

    {
<?php if (\$with_template) { ?>
        return \$this->render(\x27<?= \$template_name ?>\x27, [
            \x27controller_name\x27 => \x27<?= \$class_data->getClassName() ?>\x27,
        ]);
<?php } else { ?>
        return \$this->json([
            \x27message\x27 => \x27Welcome to your new controller!\x27,
            \x27path\x27 => \x27<?= \$relative_path; ?>\x27,
        ]);
<?php } ?>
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
        return "@Maker/controller/Controller.tpl.php";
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
        return array (  47 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<?= \"<?php\\n\" ?>

namespace <?= \$class_data->getNamespace(); ?>;

<?= \$class_data->getUseStatements(); ?>

<?= \$class_data->getClassDeclaration(); ?>

{
<?= \$generator->generateRouteForControllerMethod(\$route_path, \$route_name); ?>
    public function <?= \$method_name ?>(): <?php if (\$with_template) { ?>Response<?php } else { ?>JsonResponse<?php } ?>

    {
<?php if (\$with_template) { ?>
        return \$this->render(\x27<?= \$template_name ?>\x27, [
            \x27controller_name\x27 => \x27<?= \$class_data->getClassName() ?>\x27,
        ]);
<?php } else { ?>
        return \$this->json([
            \x27message\x27 => \x27Welcome to your new controller!\x27,
            \x27path\x27 => \x27<?= \$relative_path; ?>\x27,
        ]);
<?php } ?>
    }
}
", "@Maker/controller/Controller.tpl.php", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\maker-bundle\\templates\\controller\\Controller.tpl.php");
    }
}
