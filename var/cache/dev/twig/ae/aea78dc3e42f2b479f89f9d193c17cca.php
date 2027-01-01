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

/* @Maker/decorator/Decorator.tpl.php */
class __TwigTemplate_6dda0554fcb15a1c07fa2281a4d6b1db extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/decorator/Decorator.tpl.php"));

        // line 1
        yield "<?= \"<?php\\n\" ?>

namespace <?= \$class_data->getNamespace() ?>;

<?= \$class_data->getUseStatements(); ?>

<?= \$decorated_info->getDecorateAttributeDeclaration(); ?>

<?= \$class_data->getClassDeclaration(); ?>

{
    public function __construct(
        #[AutowireDecorated]
        private readonly <?= \$decorated_info->getShortNameInnerType(); ?> \$inner,
    ) {
    }
<?php foreach (\$decorated_info->getPublicMethods() as \$method): ?>

    <?= \$method->getDeclaration() ?>

    {
        <?php if (\$method->isStatic() && !\$class_data->hasExtends()): ?>// @TODO Implements this static method<?php endif; ?>

        <?php if (\$method->isStatic() && !\$class_data->hasExtends()): ?>// <?php endif; ?><?php if (!\$method->isReturnVoid()): ?>return <?php endif; ?><?= (\$method->isStatic()) ? \x27parent::\x27 : \x27\$this->inner->\x27 ; ?><?php echo \$method->getName() ?>(<?= \$method->getArgumentsUse() ?>);
    }
<?php endforeach; ?>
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
        return "@Maker/decorator/Decorator.tpl.php";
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

namespace <?= \$class_data->getNamespace() ?>;

<?= \$class_data->getUseStatements(); ?>

<?= \$decorated_info->getDecorateAttributeDeclaration(); ?>

<?= \$class_data->getClassDeclaration(); ?>

{
    public function __construct(
        #[AutowireDecorated]
        private readonly <?= \$decorated_info->getShortNameInnerType(); ?> \$inner,
    ) {
    }
<?php foreach (\$decorated_info->getPublicMethods() as \$method): ?>

    <?= \$method->getDeclaration() ?>

    {
        <?php if (\$method->isStatic() && !\$class_data->hasExtends()): ?>// @TODO Implements this static method<?php endif; ?>

        <?php if (\$method->isStatic() && !\$class_data->hasExtends()): ?>// <?php endif; ?><?php if (!\$method->isReturnVoid()): ?>return <?php endif; ?><?= (\$method->isStatic()) ? \x27parent::\x27 : \x27\$this->inner->\x27 ; ?><?php echo \$method->getName() ?>(<?= \$method->getArgumentsUse() ?>);
    }
<?php endforeach; ?>
}
", "@Maker/decorator/Decorator.tpl.php", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\maker-bundle\\templates\\decorator\\Decorator.tpl.php");
    }
}
