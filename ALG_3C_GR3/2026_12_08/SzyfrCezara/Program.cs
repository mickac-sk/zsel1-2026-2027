static class Cezar
{
    public static string Zaszyfruj(string wiadomosc, int klucz)
    {
        string zaszyfrowane = string.Empty;
        foreach(char litera in wiadomosc)
        {
            zaszyfrowane += ZaszyfrujLitere(litera, klucz);
        }

        return zaszyfrowane;
    }

    private static char ZaszyfrujLitere(char litera, int klucz)
    {
        if (litera == ' ') return ' ';

        return (char)(((((int)litera - 'a') + klucz) % 26) + 'a');
    }
}

class Program
{
    static void Main()
    {
        Console.WriteLine($"abc z kluczem 3: {Cezar.Zaszyfruj("abc", 3)}");
        Console.WriteLine($"xyz z kluczem 3: {Cezar.Zaszyfruj("xyz", 3)}");
        Console.WriteLine($"def z kluczem 3: {Cezar.Zaszyfruj("def", -3)}");
        Console.WriteLine($"abc z kluczem 29: {Cezar.Zaszyfruj("abc", 29)}");
        Console.WriteLine($"ab cd z kluczem 2: {Cezar.Zaszyfruj("ab cd", 2)}");
    }
}