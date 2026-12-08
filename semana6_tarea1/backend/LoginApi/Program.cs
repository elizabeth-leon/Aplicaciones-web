using System.Security.Claims;
using System.Security.Cryptography;
using System.Text;
using Microsoft.AspNetCore.Antiforgery;
using Microsoft.AspNetCore.Authentication;
using Microsoft.AspNetCore.Authentication.Cookies;
using Microsoft.AspNetCore.RateLimiting;
using System.Threading.RateLimiting;

var builder = WebApplication.CreateBuilder(args);
const string origen = "AngularLocal";
builder.Services.AddCors(o => o.AddPolicy(origen, p => p.WithOrigins("http://localhost:4200")
    .AllowAnyHeader().AllowAnyMethod().AllowCredentials()));
builder.Services.AddAuthentication(CookieAuthenticationDefaults.AuthenticationScheme)
    .AddCookie(o => {
        o.Cookie.Name = "SesionAngularNET";
        o.Cookie.HttpOnly = true;
        o.Cookie.SameSite = SameSiteMode.Lax; // Puertos distintos de localhost, mismo sitio.
        o.Cookie.SecurePolicy = CookieSecurePolicy.SameAsRequest; // HTTPS obligatorio al publicar.
        o.Cookie.Path = "/";
        o.ExpireTimeSpan = TimeSpan.FromMinutes(20);
        o.SlidingExpiration = false;
        o.Events.OnRedirectToLogin = ctx => { ctx.Response.StatusCode = 401; return Task.CompletedTask; };
        o.Events.OnRedirectToAccessDenied = ctx => { ctx.Response.StatusCode = 403; return Task.CompletedTask; };
    });
builder.Services.AddAuthorization();
builder.Services.AddAntiforgery(o => { o.HeaderName = "X-CSRF-TOKEN"; o.Cookie.Name = "AntiforgeryAngularNET"; o.Cookie.SameSite = SameSiteMode.Lax; o.Cookie.HttpOnly = true; o.Cookie.SecurePolicy = CookieSecurePolicy.SameAsRequest; });
builder.Services.AddRateLimiter(o => {
    o.RejectionStatusCode = 429;
    o.AddFixedWindowLimiter("login", opt => { opt.PermitLimit = 5; opt.Window = TimeSpan.FromMinutes(1); opt.QueueLimit = 0; });
});
var app = builder.Build();
app.UseCors(origen);
app.UseRateLimiter();
app.UseAuthentication();
app.UseAuthorization();
// Credenciales SOLO desde variables de entorno, nunca se guardan en el repositorio.
var usuarioDemo = Environment.GetEnvironmentVariable("LOGIN_USER");
var claveDemo = Environment.GetEnvironmentVariable("LOGIN_PASSWORD");
app.MapGet("/api/auth/csrf", (HttpContext ctx, IAntiforgery anti) => {
    var tokens = anti.GetAndStoreTokens(ctx);
    return Results.Ok(new { token = tokens.RequestToken });
});
app.MapPost("/api/auth/login", async (HttpContext ctx, IAntiforgery anti, LoginDatos? datos) => {
    try { await anti.ValidateRequestAsync(ctx); } catch (AntiforgeryValidationException) { return Results.BadRequest(new { mensaje = "Solicitud de seguridad inválida." }); }
    if (datos is null || string.IsNullOrWhiteSpace(datos.usuario) || string.IsNullOrWhiteSpace(datos.contrasena))
        return Results.BadRequest(new { mensaje = "Usuario y contraseña son obligatorios." });
    if (string.IsNullOrWhiteSpace(usuarioDemo) || string.IsNullOrWhiteSpace(claveDemo))
        return Results.Problem("Configure LOGIN_USER y LOGIN_PASSWORD en el servidor.", statusCode: 500);
    static bool Igual(string a, string b) {
        var x = SHA256.HashData(Encoding.UTF8.GetBytes(a)); var y = SHA256.HashData(Encoding.UTF8.GetBytes(b));
        return CryptographicOperations.FixedTimeEquals(x, y);
    }
    if (!Igual(datos.usuario, usuarioDemo) || !Igual(datos.contrasena, claveDemo))
        return Results.Json(new { mensaje = "Credenciales inválidas." }, statusCode: 401);
    var identidad = new ClaimsIdentity(new[] { new Claim(ClaimTypes.Name, usuarioDemo) }, CookieAuthenticationDefaults.AuthenticationScheme);
    await ctx.SignInAsync(CookieAuthenticationDefaults.AuthenticationScheme, new ClaimsPrincipal(identidad), new AuthenticationProperties { IsPersistent = false, ExpiresUtc = DateTimeOffset.UtcNow.AddMinutes(20), AllowRefresh = false });
    return Results.Ok(new { nombre = usuarioDemo });
}).RequireRateLimiting("login");
app.MapGet("/api/auth/session", (ClaimsPrincipal usuario) =>
    Results.Ok(new { nombre = usuario.Identity?.Name })).RequireAuthorization();
app.MapPost("/api/auth/logout", async (HttpContext ctx, IAntiforgery anti) => {
    try { await anti.ValidateRequestAsync(ctx); } catch (AntiforgeryValidationException) { return Results.BadRequest(new { mensaje = "Solicitud de seguridad inválida." }); }
    await ctx.SignOutAsync(CookieAuthenticationDefaults.AuthenticationScheme);
    return Results.Ok(new { mensaje = "Sesión finalizada." });
}).RequireAuthorization();
app.Run();
record LoginDatos(string usuario, string contrasena);
