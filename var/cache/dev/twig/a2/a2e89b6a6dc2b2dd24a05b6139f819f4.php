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

/* @Maker/security/formLogin/LoginController.tpl.php */
class __TwigTemplate_f408bb45b4023418302333c4ef010e1a extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "@Maker/security/formLogin/LoginController.tpl.php"));

        // line 1
        yield "<?= \"<?php\\n\" ?>

namespace <?= \$namespace; ?>;

<?= \$use_statements; ?>

class <?= \$controller_name ?> extends AbstractController
{
    #[Route(path: \x27/login\x27, name: \x27app_login\x27)]
    public function login(AuthenticationUtils \$authenticationUtils): Response
    {
        // get the login error if there is one
        \$error = \$authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        \$lastUsername = \$authenticationUtils->getLastUsername();

        return \$this->render(\x27<?= \$template_path ?>/login.html.twig\x27, [
            \x27last_username\x27 => \$lastUsername,
            \x27error\x27 => \$error,
        ]);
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
        return "@Maker/security/formLogin/LoginController.tpl.php";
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

class <?= \$controller_name ?> extends AbstractController
{
    #[Route(path: \x27/login\x27, name: \x27app_login\x27)]
    public function login(AuthenticationUtils \$authenticationUtils): Response
    {
        // get the login error if there is one
        \$error = \$authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        \$lastUsername = \$authenticationUtils->getLastUsername();

        return \$this->render(\x27<?= \$template_path ?>/login.html.twig\x27, [
            \x27last_username\x27 => \$lastUsername,
            \x27error\x27 => \$error,
        ]);
    }
}
", "@Maker/security/formLogin/LoginController.tpl.php", "C:\\laragonn\\www\\Les-Anciens-de-Saint-Vincent\\vendor\\symfony\\maker-bundle\\templates\\security\\formLogin\\LoginController.tpl.php");
    }
}
