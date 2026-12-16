class Osoba
{
    public string Imie;
    public string Klasa;
    public int RokUrodzernia;

    public Osoba(string imie, string klasa, int rokUrodzenia)
    {
        Imie = imie;
        Klasa = klasa;
        RokUrodzernia = rokUrodzenia;
    }
}

class Program
{
    static void Main()
    {
        Osoba[] doPosortowania =
        {
            new Osoba("Anna", "2", 2014),
            new Osoba("Bartosz", "1", 2012),
            new Osoba("Stefan", "5", 2010),
            new Osoba("Ela", "1", 2012)
        };

        int[] doPosortowaniaInt = { 5, 9, 14, 5, 3, 8, 10, 1 };

        Sortowanie(doPosortowaniaInt);
        foreach(int i in doPosortowaniaInt)
        {
            Console.Write($"{i}\t");
        }
    }

    static void Sortowanie(Osoba[] tab)
    {
        for(int i = 0; i < tab.Length - 1; i++)
        {
            for(int j = 0; j < tab.Length - 1; j++)
            {
                if (tab[j].RokUrodzernia > tab[j + 1].RokUrodzernia)
                {
                    Osoba tymczasowa = tab[j];
                    tab[j] = tab[j + 1];
                    tab[j + 1] = tymczasowa;
                }
            }
        }
    }
}