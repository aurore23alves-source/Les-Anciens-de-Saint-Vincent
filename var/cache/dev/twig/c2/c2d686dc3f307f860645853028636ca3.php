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

/* @Maker/serializer/Encoder.tpl.php */
class __TwigTemplate_f9e18b3a6c77ca4b75a5ba780f595620 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/serializer/Encoder.tpl.php"));

        // line 1
        yield "<?= \"<?php\\n\" ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements; ?>

class <?= \$class_name ?> implements EncoderInterface, DecoderInterface
{
    public const FORMAT = \x27<?= \$format ?>\x27;

    public function encode(mixed \$data, string \$format, array \$context = []): string
    {
        // TODO: return your encoded data
        return \x27\x27;
    }

    public function supportsEncoding(string \$format): bool
    {
        return self::FORMAT === \$format;
    }

    public function decode(string \$data, string \$format, array \$context = []): mixed
    {
        // TODO: return your decoded data
        return \x27\x27;
    }

    public function supportsDecoding(string \$format): bool
    {
        return self::FORMAT === \$format;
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
        return "@Maker/serializer/Encoder.tpl.php";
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

namespace <?= \$namespace; ?>;

<?= \$use_statements; ?>

class <?= \$class_name ?> implements EncoderInterface, DecoderInterface
{
    public const FORMAT = \x27<?= \$format ?>\x27;

    public function encode(mixed \$data, string \$format, array \$context = []): string
    {
        // TODO: return your encoded data
        return \x27\x27;
    }

    public function supportsEncoding(string \$format): bool
    {
        return self::FORMAT === \$format;
    }

    public function decode(string \$data, string \$format, array \$context = []): mixed
    {
        // TODO: return your decoded data
        return \x27\x27;
    }

    public function supportsDecoding(string \$format): bool
    {
        return self::FORMAT === \$format;
    }
}
", "@Maker/serializer/Encoder.tpl.php", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\maker-bundle\\templates\\serializer\\Encoder.tpl.php");
    }
}
